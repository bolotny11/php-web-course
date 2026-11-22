<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class RoutesTest extends WebTestCase
{
    public function testHomePage(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Нить');
    }

    public function testHealthReturnsJson(): void
    {
        $client = static::createClient();
        $client->request('GET', '/health');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type', 'application/json');

        $data = $this->decode($client->getResponse()->getContent());
        $this->assertSame('ok', $data['status']);
    }

    public function testExistingCustomer(): void
    {
        $client = static::createClient();
        $client->request('GET', '/customers/1');

        $this->assertResponseIsSuccessful();

        $data = $this->decode($client->getResponse()->getContent());
        $this->assertSame(1, $data['id']);
        $this->assertSame('Анна Смирнова', $data['name']);
    }

    public function testMissingCustomerReturns404(): void
    {
        $client = static::createClient();
        $client->request('GET', '/customers/999');

        $this->assertResponseStatusCodeSame(404);
    }

    public function testNonNumericCustomerIdIsNotRouted(): void
    {
        $client = static::createClient();
        $client->request('GET', '/customers/abc');

        $this->assertResponseStatusCodeSame(404);
    }

    public function testUnknownUrlReturns404(): void
    {
        $client = static::createClient();
        $client->request('GET', '/unknown-url');

        $this->assertResponseStatusCodeSame(404);
    }

    public function testOrdersWithUnknownStatusReturns400(): void
    {
        $client = static::createClient();
        $client->request('GET', '/orders?status=bad');

        $this->assertResponseStatusCodeSame(400);
    }

    public function testRequestInfoReturnsOnlySafeFields(): void
    {
        $client = static::createClient();
        $client->request('GET', '/request-info?x=1');

        $this->assertResponseIsSuccessful();

        $data = $this->decode($client->getResponse()->getContent());
        $this->assertSame(['method', 'path', 'query', 'userAgent'], array_keys($data));
        $this->assertSame('GET', $data['method']);
        $this->assertSame('/request-info', $data['path']);
        $this->assertSame(['x' => '1'], $data['query']);
    }

    /**
     * @return array<string, mixed>
     */
    private function decode(string|false $content): array
    {
        return json_decode((string) $content, true, 512, JSON_THROW_ON_ERROR);
    }
}
