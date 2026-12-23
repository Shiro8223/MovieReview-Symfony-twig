<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Permanently deletes a member's account (UK GDPR right to erasure).
 *
 * Removed with the user (explicit SQL in one transaction, mirroring the schema's ON DELETE rules):
 * their reviews and director reviews, reactions they gave, watched list, reports they made, and reactions/
 * reports on their reviews. Films they added stay, credited to nobody (ON DELETE SET NULL). Their avatar file
 * is deleted. Afterwards the cached numbers that depended on them are recomputed: the rating of every film they
 * reviewed and the reaction count of every review they reacted to.
 */
final class AccountDeleter
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ImageUploader $imageUploader,
        private readonly RatingStatistics $ratingStatistics,
        private readonly DirectorStatistics $directorStatistics,
    ) {
    }

    /** Why this account may not be deleted right now, or null when it may. */
    public function refusal(User $user): ?string
    {
        if (\in_array(User::ROLE_ADMIN, $user->getRoles(), true)) {
            $admins = (int) $this->entityManager->getConnection()->fetchOne("SELECT COUNT(*) FROM \"user\" WHERE roles LIKE '%ROLE_ADMIN%'");
            if ($admins <= 1) {
                return 'You are the only administrator. Promote someone else to administrator before deleting your account.';
            }
        }

        return null;
    }

    public function delete(User $user): void
    {
        $db = $this->entityManager->getConnection();
        $id = (int) $user->getId();
        $movieIds = array_map('intval', $db->fetchFirstColumn('SELECT DISTINCT movie_id FROM review WHERE author_id = ?', [$id]));
        $reviewIds = array_map('intval', $db->fetchFirstColumn('SELECT DISTINCT review_id FROM review_reaction WHERE user_id = ?', [$id]));
        $avatar = $user->getAvatarFilename();

        $db->beginTransaction();
        try {
            // Explicit clean-up, so the result does not depend on the database enforcing ON DELETE rules
            // (SQLite cannot switch foreign keys on inside an open transaction, e.g. in the test suite).
            $db->executeStatement('UPDATE movie SET added_by_id = NULL WHERE added_by_id = ?', [$id]);
            $db->executeStatement('DELETE FROM review_report WHERE reporter_id = ? OR review_id IN (SELECT id FROM review WHERE author_id = ?) OR director_review_id IN (SELECT id FROM director_review WHERE author_id = ?)', [$id, $id, $id]);
            $db->executeStatement('DELETE FROM review_reaction WHERE user_id = ? OR review_id IN (SELECT id FROM review WHERE author_id = ?)', [$id, $id]);
            $db->executeStatement('DELETE FROM watched_film WHERE user_id = ?', [$id]);
            $db->executeStatement('DELETE FROM review WHERE author_id = ?', [$id]);
            $db->executeStatement('DELETE FROM director_review WHERE author_id = ?', [$id]);
            $db->executeStatement('DELETE FROM "user" WHERE id = ?', [$id]);

            foreach (array_chunk($reviewIds, 500) as $chunk) {
                $db->executeStatement(\sprintf(
                    'UPDATE review SET reaction_count = (SELECT COUNT(*) FROM review_reaction x WHERE x.review_id = review.id) WHERE id IN (%s)',
                    implode(',', $chunk),
                ));
            }
            foreach (array_chunk($movieIds, 500) as $chunk) {
                $db->executeStatement(\sprintf(
                    'UPDATE movie SET review_count = (SELECT COUNT(*) FROM review r WHERE r.movie_id = movie.id AND r.hidden = 0),
                        average_rating = (SELECT AVG(r.rating) FROM review r WHERE r.movie_id = movie.id AND r.hidden = 0) WHERE id IN (%s)',
                    implode(',', $chunk),
                ));
            }
            $db->commit();
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }

        $this->entityManager->clear(); // cached entities may still hold the old numbers
        $this->imageUploader->remove($avatar);
        $this->ratingStatistics->reset();
        $this->directorStatistics->reset();
    }
}
