<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Genre;
use App\Entity\Movie;
use App\Entity\Person;
use App\Entity\Review;
use App\Tests\AppWebTestCase;
use Symfony\Component\DomCrawler\Field\ChoiceFormField;
use Symfony\Component\DomCrawler\Field\FileFormField;
use Symfony\Component\DomCrawler\Form;

/**
 * Intermediate requirement: a user can add a movie that does not exist yet; others can then review it.
 * Advanced: image upload, people reuse, role-based edit/delete.
 */
final class MovieWorkflowTest extends AppWebTestCase
{
    public function testMemberAddsAMovieReusingExistingPeopleAndIsSentToTheReviewForm(): void
    {
        $peopleBefore = $this->em()->getRepository(Person::class)->count([]);
        $this->loginAs('chloe@cinecritique.test');

        $crawler = $this->client->request('GET', '/movies/new');
        $form = $crawler->selectButton('Add movie & write review')->form([
            'movie[title]' => 'The Irishman',
            'movie[releaseYear]' => '2019',
            'movie[runningTime]' => '209',
            'movie[director]' => 'martin scorsese',                       // existing person, different case
            'movie[cast]' => 'Robert De Niro, Al Pacino, Joe Pesci, Anna Paquin', // 3 existing + 1 new
            'movie[synopsis]' => 'An ageing hitman looks back on a life of loyalty and violence.',
        ]);
        $this->tickGenres($form, 'Crime', 'Drama');
        $this->upload($form, $this->makePng());
        $this->client->submit($form);

        self::assertResponseRedirects('/movies/the-irishman-2019/review');
        $this->client->followRedirect();
        self::assertSelectorTextContains('h1', 'The Irishman (2019)');

        $movie = $this->movie('the-irishman-2019');
        self::assertSame('Martin Scorsese', $movie->getDirector()?->getName(), 'Existing director reused');
        self::assertCount(4, $movie->getCast());
        self::assertSame($peopleBefore + 1, $this->em()->getRepository(Person::class)->count([]), 'Only Anna Paquin is new');
        self::assertSame('chloe@cinecritique.test', $movie->getAddedBy()?->getEmail());

        // Poster stored under the (test) upload directory with a safe generated name.
        self::assertMatchesRegularExpression('#^posters/poster-[a-f0-9]{12}\.png$#', (string) $movie->getPosterFilename());
        self::assertFileExists(static::getContainer()->getParameter('app.upload_dir').'/'.$movie->getPosterFilename());
    }

    public function testNonImageUploadIsRejected(): void
    {
        $this->loginAs('chloe@cinecritique.test');
        $crawler = $this->client->request('GET', '/movies/new');
        $form = $crawler->selectButton('Add movie & write review')->form([
            'movie[title]' => 'Not A Poster',
            'movie[releaseYear]' => '2020',
            'movie[runningTime]' => '90',
            'movie[director]' => 'Someone New',
            'movie[cast]' => 'Somebody Else',
        ]);
        $this->tickGenres($form, 'Drama');
        $txt = tempnam(sys_get_temp_dir(), 'txt');
        file_put_contents($txt, 'definitely not an image');
        $this->upload($form, $txt);
        $this->client->submit($form);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('body', 'Please upload a JPEG, PNG or WebP image.');
    }

    /** Ticks genre checkboxes by NAME (robust to genre ordering), matching the checkbox value to the genre id. */
    private function tickGenres(Form $form, string ...$names): void
    {
        $boxes = $form['movie[genres]'];
        self::assertIsArray($boxes);

        foreach ($names as $name) {
            $genre = $this->em()->getRepository(Genre::class)->findOneBy(['name' => $name]);
            self::assertNotNull($genre);
            foreach ($boxes as $box) {
                self::assertInstanceOf(ChoiceFormField::class, $box);
                if (\in_array((string) $genre->getId(), $box->availableOptionValues(), true)) {
                    $box->tick();
                }
            }
        }
    }

    private function upload(Form $form, string $path): void
    {
        $field = $form['movie[posterFile]'];
        self::assertInstanceOf(FileFormField::class, $field);
        $field->upload($path);
    }

    private function makePng(): string
    {
        $path = sys_get_temp_dir().'/poster.png';
        $image = imagecreatetruecolor(20, 30);
        imagefill($image, 0, 0, (int) imagecolorallocate($image, 200, 120, 0));
        imagepng($image, $path);

        return $path;
    }
}
