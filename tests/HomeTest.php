<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class HomeTest extends WebTestCase
{
    public function testTheHomePageAnswers(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Welcome');
    }

    /** No database: the page is served, a missing one is a 404, and nothing is written (no page view, no file). */
    public function testItRunsWithoutADatabase(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        self::assertResponseIsSuccessful();
        $client->request('GET', '/missing');
        self::assertResponseStatusCodeSame(404);

        self::assertSame([], glob(\dirname(__DIR__).'/var/*.{db,sqlite}', \GLOB_BRACE) ?: []);
    }

    public function testTheHomePageSpeaksFrench(): void
    {
        $client = static::createClient();
        $client->request('GET', '/', server: ['HTTP_ACCEPT_LANGUAGE' => 'fr']);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Bienvenue');
    }
}
