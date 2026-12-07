<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Tests\AppWebTestCase;

final class CustomerListTest extends AppWebTestCase
{
    public function testSearchFiltersList(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/customers', ['search' => 'орлов']);

        $this->assertResponseIsSuccessful();
        $this->assertCount(1, $crawler->filter('tbody tr'));
        $this->assertSelectorTextContains('tbody', 'Дмитрий Орлов');
    }

    public function testSearchWithoutResults(): void
    {
        $client = static::createClient();
        $client->request('GET', '/customers', ['search' => 'такого-нет']);

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('tbody', 'Ничего не найдено');
    }

    public function testSortByName(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/customers', ['sort' => 'name']);

        $this->assertResponseIsSuccessful();

        $rows = $crawler->filter('tbody tr');
        $this->assertStringContainsString('Анна Смирнова', $rows->eq(0)->text());
        $this->assertStringContainsString('Студия «Контур»', $rows->eq(4)->text());
    }

    public function testSortByEmail(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/customers', ['sort' => 'email']);

        $this->assertResponseIsSuccessful();

        $rows = $crawler->filter('tbody tr');
        $this->assertStringContainsString('anna@example.com', $rows->eq(0)->text());
        $this->assertStringContainsString('contour@example.com', $rows->eq(1)->text());
    }

    public function testUnknownSortFieldReturns400(): void
    {
        $client = static::createClient();
        $client->request('GET', '/customers', ['sort' => 'password']);

        $this->assertResponseStatusCodeSame(400);
        $this->assertSelectorTextContains('.form-error', 'Сортировка по этому полю недоступна');
    }

    public function testSearchQueryIsEscaped(): void
    {
        $client = static::createClient();
        $payload = '<script>alert(1)</script>';
        $client->request('GET', '/customers', ['search' => $payload]);

        $this->assertResponseIsSuccessful();
        $this->assertStringNotContainsString($payload, (string) $client->getResponse()->getContent());
    }
}
