<?php

namespace App\Tests\Controller\Contact;

use App\Factory\UserFactory;
use App\Tests\Support\ControllerTester;

class CreateCest
{
    public function formCreateAccessUser(ControllerTester $I): void
    {
        $user = UserFactory::createOne([
            'email' => 'root@example.com',
            'lastname' => 'Daret',
            'firstname' => 'Hugo',
            'roles' => ['ROLE_USER'],
        ]);
        $realUser = $user->object();
        $I->amLoggedInAs($realUser);
        $I->amOnPage('/contact/create');
        $I->seeInTitle("Création d'un nouveau contact");
        $I->see("Création d'un nouveau contact", 'h1');
    }

    public function formCreateAccessAdmin(ControllerTester $I): void
    {
        $user = UserFactory::createOne([
            'email' => 'root@example.com',
            'lastname' => 'Daret',
            'firstname' => 'Tom',
            'roles' => ['ROLE_ADMIN'],
        ]);
        $realUser = $user->object();
        $I->amLoggedInAs($realUser);
        $I->amOnPage('/contact/create');
        $I->seeInTitle("Création d'un nouveau contact");
        $I->see("Création d'un nouveau contact", 'h1');
    }
}
