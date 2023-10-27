<?php

namespace App\Tests\Controller\Contact;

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
        $I->seeNumberOfElements('a', 5);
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
        $aLink_name = $I->grabMultiple('a');
        $I->assertEquals('Masson, Marc', $aLink_name[0], "Expected: 'Masson, Marc'. Actual: ".$aLink_name[0]);
        $I->assertEquals('Ribeiro, Rémy', $aLink_name[1], "Expected: 'Ribeiro, Rémy'. Actual: ".$aLink_name[1]);
        $I->assertEquals('Robin, Yves', $aLink_name[2], "Expected: 'Robin, Yves'. Actual: ".$aLink_name[2]);
        $I->assertEquals('Thibault, Roger', $aLink_name[3], "Expected: 'Thibault, Roger'. Actual: ".$aLink_name[3]);
    }
}
