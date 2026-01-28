<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture implements FixtureGroupInterface
{
    public const ADMIN_USER_REFERENCE = 'admin-user';
    public const WRITER_USER_REFERENCE = 'writer-user';
    public const READER_USER_REFERENCE = 'reader-user';

    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        // Utilisateur Admin
        $admin = new User();
        $admin->setUsername('admin');
        $admin->setEmail('admin@blogify.local');
        $admin->setFirstName('Admin');
        $admin->setLastName('Blogify');
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $admin->setRoles(['ROLE_ADMIN', 'ROLE_WRITER']);
        $admin->setCreatedAt(new \DateTimeImmutable());
        $admin->setUpdatedAt(new \DateTimeImmutable());
        $admin->setBio('Administrateur de la plateforme Blogify');
        $manager->persist($admin);
        $this->addReference(self::ADMIN_USER_REFERENCE, $admin);

        // Utilisateur Writer (rédacteur)
        $writer = new User();
        $writer->setUsername('writer');
        $writer->setEmail('writer@blogify.local');
        $writer->setFirstName('Jean');
        $writer->setLastName('Dupont');
        $writer->setPassword($this->passwordHasher->hashPassword($writer, 'writer123'));
        $writer->setRoles(['ROLE_WRITER']);
        $writer->setCreatedAt(new \DateTimeImmutable());
        $writer->setUpdatedAt(new \DateTimeImmutable());
        $writer->setBio('Rédacteur passionné de technologie');
        $manager->persist($writer);
        $this->addReference(self::WRITER_USER_REFERENCE, $writer);

        // Utilisateur Reader (lecteur)
        $reader = new User();
        $reader->setUsername('reader');
        $reader->setEmail('reader@blogify.local');
        $reader->setFirstName('Marie');
        $reader->setLastName('Martin');
        $reader->setPassword($this->passwordHasher->hashPassword($reader, 'reader123'));
        $reader->setRoles(['ROLE_USER']);
        $reader->setCreatedAt(new \DateTimeImmutable());
        $reader->setUpdatedAt(new \DateTimeImmutable());
        $manager->persist($reader);
        $this->addReference(self::READER_USER_REFERENCE, $reader);

        $manager->flush();
    }

    public static function getGroups(): array
    {
        return ['base', 'test', 'dev'];
    }
}
