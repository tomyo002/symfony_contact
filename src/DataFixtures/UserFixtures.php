<?php

namespace App\DataFixtures;

use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class UserFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        UserFactory::createSequence(
            [
                ['email' => 'root@example.com',
                    'lastname' => 'Stark',
                    'firstname' => 'Tony',
                    'roles' => ['ROLE_ADMIN']],
                ['email' => 'user@example.com',
                    'lastname' => 'Parker',
                    'firstname' => 'Peter',
                    'roles' => ['ROLE_USER']],
            ]
        );
        UserFactory::createMany(10);
    }
}
