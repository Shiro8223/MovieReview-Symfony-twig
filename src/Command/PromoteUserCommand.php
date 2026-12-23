<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Bootstraps role levels from the command line - needed in production, where the very first
 * administrator cannot be created through the (admin-only) web interface.
 *
 *     php bin/console app:user:promote someone@example.com ROLE_ADMIN
 */
#[AsCommand(name: 'app:user:promote', description: 'Set the role level of a registered user (ROLE_USER, ROLE_MODERATOR or ROLE_ADMIN)')]
final class PromoteUserCommand extends Command
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly EntityManagerInterface $entityManager,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::REQUIRED, 'E-mail address of the account')
            ->addArgument('role', InputArgument::OPTIONAL, 'ROLE_USER, ROLE_MODERATOR or ROLE_ADMIN', User::ROLE_ADMIN);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = mb_strtolower(trim((string) $input->getArgument('email')));
        $role = strtoupper((string) $input->getArgument('role'));

        if (!\in_array($role, User::ASSIGNABLE_ROLES, true)) {
            $io->error(\sprintf('Unknown role "%s". Use one of: %s.', $role, implode(', ', User::ASSIGNABLE_ROLES)));

            return Command::INVALID;
        }

        $user = $this->users->findOneBy(['email' => $email]);
        if (null === $user) {
            $io->error(\sprintf('No user is registered with "%s".', $email));

            return Command::FAILURE;
        }

        $user->setRoles(User::ROLE_USER === $role ? [] : [$role]);
        $this->entityManager->flush();

        $io->success(\sprintf('%s (%s) is now %s.', $user->getDisplayName(), $email, $role));

        return Command::SUCCESS;
    }
}
