<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Create ADMIN user
        $admin = new User();
        $admin->setEmail('admin@gmail.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setIsActive(true);
        $hashedPassword = $this->passwordHasher->hashPassword(
            $admin,
            'admin123'
        );
        $admin->setPassword($hashedPassword);
        $manager->persist($admin);

        // Create STAFF user
        $staff = new User();
        $staff->setEmail('staff@gmail.com');
        $staff->setRoles(['ROLE_STAFF']);
        $staff->setIsActive(true);
        $hashedPassword = $this->passwordHasher->hashPassword(
            $staff,
            'staff123'
        );
        $staff->setPassword($hashedPassword);
        $manager->persist($staff);

        // Create CUSTOMER user
        $customer = new User();
        $customer->setEmail('customer@gmail.com');
        $customer->setRoles(['ROLE_USER']);
        $customer->setIsActive(true);
        $hashedPassword = $this->passwordHasher->hashPassword(
            $customer,
            'customer123'
        );
        $customer->setPassword($hashedPassword);
        $manager->persist($customer);

        $manager->flush();
    }
}