<?php

namespace App\Tests\Controller\Contact;

use App\Factory\CategoryFactory;
use App\Factory\ContactFactory;
use App\Tests\Support\ControllerTester;

class IndexCest
{
    public function NumberOfContact(ControllerTester $I): void
    {
        ContactFactory::createMany(5);
        $I->amOnPage('/contact');
        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle('Liste des contacts');
        $I->see('Liste des contacts', 'h1');
        $I->seeNumberOfElements('.contacts a.contact', 5);
    }

    public function RouteIsConfig(ControllerTester $I): void
    {
        ContactFactory::createOne(['firstname' => 'Joe', 'lastname' => 'Aaaaaaaaaaaaaaa']);
        ContactFactory::createMany(5);
        $I->amOnPage('/contact');
        $I->seeResponseCodeIsSuccessful();
        $I->click('Aaaaaaaaaaaaaaa, Joe');
        $I->seeCurrentRouteIs('app_contact_show', ['id' => 1]);
    }

    public function TestContactCorrectementTrier(ControllerTester $I): void
    {
        ContactFactory::createSequence(
            [
                ['lastname' => 'Thibault', 'firstname' => 'Roger'],
                ['lastname' => 'Masson', 'firstname' => 'Marc'],
                ['lastname' => 'Robin', 'firstname' => 'Yves'],
                ['lastname' => 'Ribeiro', 'firstname' => 'Rémy'],
            ]
        );
        $I->amOnPage('/contact');
        $I->seeResponseCodeIsSuccessful();
        $aLink_name = $I->grabMultiple('.contacts a.contact');
        $I->assertEquals(['Masson, Marc', 'Ribeiro, Rémy', 'Robin, Yves', 'Thibault, Roger'], $aLink_name);
    }

    public function TestSearch(ControllerTester $I): void
    {
        ContactFactory::createSequence(
            [
                ['lastname' => 'Thibault', 'firstname' => 'Roger'],
                ['lastname' => 'Masson', 'firstname' => 'Marc'],
                ['lastname' => 'Robin', 'firstname' => 'Yves'],
                ['lastname' => 'Ribeiro', 'firstname' => 'Robin'],
            ]
        );
        $I->amOnPage('/contact?search=Robin');
        $I->seeResponseCodeIsSuccessful();
        $aLink_name = $I->grabMultiple('.contacts a.contact');
        $I->assertEquals(['Ribeiro, Robin', 'Robin, Yves'], $aLink_name);
    }
}
