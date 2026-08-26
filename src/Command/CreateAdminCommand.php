<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'CreateAdmin',
    description: 'Crée un utilisateur administrateur en base de données.',
)]
class CreateAdminCommand extends Command
{
    // Injection des services nécessaires (Doctrine et le hacheur de mot de passe)
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::REQUIRED, 'L\'adresse email de l\'administrateur')
            ->addArgument('password', InputArgument::REQUIRED, 'Le mot de passe en clair')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $email = $input->getArgument('email');
        $plainPassword = $input->getArgument('password');

        // 1. Création de l'entité User
        $user = new User();
        $user->setEmail($email);
        $user->setRoles(['ROLE_ADMIN']);

        // 2. Hashage sécurisé du mot de passe
        $hashedPassword = $this->passwordHasher->hashPassword($user, $plainPassword);
        $user->setPassword($hashedPassword);

        // 3. Sauvegarde dans la base de données
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $io->success(sprintf('Administrateur %s créé avec succès ! Vous pouvez maintenant vous connecter.', $email));

        return Command::SUCCESS;
    }
}
