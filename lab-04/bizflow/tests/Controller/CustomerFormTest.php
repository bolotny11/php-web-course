<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Tests\AppWebTestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class CustomerFormTest extends AppWebTestCase
{
    /** Значения, которые проходят все проверки формы. */
    private const VALID = [
        'customer[name]' => 'Тест Тестов',
        'customer[email]' => 'test@example.com',
        'customer[phone]' => '+7 900 111-22-33',
        'customer[company]' => 'ООО Тест',
        'customer[comment]' => 'Обычный комментарий.',
    ];

    /** Адрес нового клиента: в списке по умолчанию пять клиентов, новый получит номер 6. */
    private const NEW_CUSTOMER_PATH = '/customers/6';

    public function testCustomerListOpens(): void
    {
        $client = static::createClient();
        $client->request('GET', '/customers');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Клиенты');
    }

    public function testNewFormOpens(): void
    {
        $client = static::createClient();
        $client->request('GET', '/customers/new');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form input[name="customer[name]"]');
        $this->assertSelectorExists('form input[name="customer[email]"]');
        $this->assertSelectorExists('form input[name="customer[phone]"]');
        $this->assertSelectorExists('form input[name="customer[company]"]');
        $this->assertSelectorExists('form textarea[name="customer[comment]"]');
        $this->assertSelectorExists('form input[name="customer[_token]"]');
    }

    public function testSuccessfulCreationRedirectsAndShowsFlash(): void
    {
        $client = static::createClient();
        $this->submitNewForm($client, []);

        $this->assertResponseRedirects(self::NEW_CUSTOMER_PATH, 302);

        $client->followRedirect();

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('.flash', 'добавлен');
        $this->assertSelectorTextContains('h1', 'Тест Тестов');
    }

    /**
     * @param array<string, string> $override
     */
    #[DataProvider('invalidSubmissions')]
    public function testInvalidSubmissionIsRejected(array $override, string $expectedMessage): void
    {
        $client = static::createClient();
        $this->submitNewForm($client, $override);

        $this->assertResponseStatusCodeSame(422);
        $this->assertStringContainsString($expectedMessage, $this->content($client));
        $this->assertCustomerNotCreated($client);
    }

    /**
     * @return iterable<string, array{array<string, string>, string}>
     */
    public static function invalidSubmissions(): iterable
    {
        $longEmail = str_repeat('a', 60) . '@' . str_repeat('b', 60) . '.' . str_repeat('c', 60) . '.com';

        yield 'пустое имя' => [['customer[name]' => ''], 'Укажите имя клиента.'];
        yield 'имя из одних пробелов' => [['customer[name]' => '     '], 'Укажите имя клиента.'];
        yield 'слишком короткое имя' => [['customer[name]' => 'А'], 'Имя слишком короткое'];
        yield 'слишком длинное имя' => [['customer[name]' => str_repeat('а', 101)], 'Имя слишком длинное'];
        yield 'пустой email' => [['customer[email]' => ''], 'Укажите email.'];
        yield 'email без собаки' => [['customer[email]' => 'abc'], 'Укажите корректный email.'];
        yield 'email без домена' => [['customer[email]' => 'user@'], 'Укажите корректный email.'];
        yield 'слишком длинный email' => [['customer[email]' => $longEmail], 'Email слишком длинный'];
        yield 'слишком длинный телефон' => [['customer[phone]' => str_repeat('1', 31)], 'Телефон слишком длинный'];
        yield 'слишком длинное название компании' => [['customer[company]' => str_repeat('а', 121)], 'Название компании слишком длинное'];
        yield 'слишком длинный комментарий' => [['customer[comment]' => str_repeat('а', 501)], 'Комментарий слишком длинный'];
    }

    public function testWrongCsrfTokenIsRejected(): void
    {
        $client = static::createClient();
        $values = $this->validPostValues($client);
        $values['customer']['_token'] = 'wrong-token';

        $client->request('POST', '/customers/new', $values);

        $this->assertResponseStatusCodeSame(422);
        $this->assertStringContainsString('Недействительный токен формы', $this->content($client));
        $this->assertCustomerNotCreated($client);
    }

    public function testMissingCsrfTokenIsRejected(): void
    {
        $client = static::createClient();
        $values = $this->validPostValues($client);
        unset($values['customer']['_token']);

        $client->request('POST', '/customers/new', $values);

        $this->assertResponseStatusCodeSame(422);
        $this->assertCustomerNotCreated($client);
    }

    public function testUnknownFieldIsRejected(): void
    {
        $client = static::createClient();
        $values = $this->validPostValues($client);
        $values['customer']['role'] = 'admin';

        $client->request('POST', '/customers/new', $values);

        $this->assertResponseStatusCodeSame(422);
        $this->assertStringContainsString('Форма содержит лишние поля', $this->content($client));
        $this->assertCustomerNotCreated($client);
    }

    #[DataProvider('xssPayloads')]
    public function testHtmlInUserDataIsEscaped(string $payload): void
    {
        $client = static::createClient();
        $this->submitNewForm($client, [
            'customer[name]' => $payload,
            'customer[company]' => $payload,
            'customer[comment]' => $payload,
        ]);

        $this->assertResponseRedirects(self::NEW_CUSTOMER_PATH, 302);

        $client->followRedirect();
        $content = $this->content($client);

        // Сырой HTML на странице отсутствует, зато есть его экранированный текст.
        $this->assertStringNotContainsString($payload, $content);
        $this->assertStringContainsString(
            htmlspecialchars($payload, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
            $content
        );

        foreach (['/customers', self::NEW_CUSTOMER_PATH . '/edit'] as $path) {
            $client->request('GET', $path);

            $this->assertResponseIsSuccessful();
            $this->assertStringNotContainsString($payload, $this->content($client), $path);
        }
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function xssPayloads(): iterable
    {
        yield 'script' => ['<script>alert(1)</script>'];
        yield 'img onerror' => ['<img src=x onerror=alert(1)>'];
        yield 'svg onload' => ['"><svg onload=alert(1)>'];
        yield 'обычный html' => ['<b>bold</b>'];
    }

    public function testHtmlInInvalidSubmissionIsEscaped(): void
    {
        $client = static::createClient();
        $payload = '<script>alert(1)</script>';

        $this->submitNewForm($client, ['customer[email]' => $payload]);

        $this->assertResponseStatusCodeSame(422);
        $this->assertStringNotContainsString($payload, $this->content($client));
    }

    public function testEditUpdatesCustomer(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/customers/1/edit');

        $this->assertResponseIsSuccessful();
        $this->assertInputValueSame('customer[name]', 'Анна Смирнова');

        $form = $crawler->selectButton('Сохранить')->form(['customer[name]' => 'Анна Новикова']);
        $client->submit($form);

        $this->assertResponseRedirects('/customers/1', 302);

        $client->followRedirect();

        $this->assertSelectorTextContains('h1', 'Анна Новикова');
        $this->assertSelectorTextContains('.flash', 'обновлены');
    }

    public function testEditWithInvalidEmailIsRejected(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/customers/1/edit');

        $form = $crawler->selectButton('Сохранить')->form(['customer[email]' => 'abc']);
        $client->submit($form);

        $this->assertResponseStatusCodeSame(422);
        $this->assertStringContainsString('Укажите корректный email.', $this->content($client));

        $client->request('GET', '/customers/1');

        $this->assertSelectorTextContains('dl', 'anna@example.com');
    }

    /**
     * @param array<string, string> $override
     */
    private function submitNewForm(KernelBrowser $client, array $override): void
    {
        $crawler = $client->request('GET', '/customers/new');
        $form = $crawler->selectButton('Создать')->form(array_merge(self::VALID, $override));

        $client->submit($form);
    }

    /**
     * Значения формы вместе с настоящим CSRF-токеном, чтобы испортить их перед отправкой.
     *
     * @return array<string, mixed>
     */
    private function validPostValues(KernelBrowser $client): array
    {
        $crawler = $client->request('GET', '/customers/new');

        return $crawler->selectButton('Создать')->form(self::VALID)->getPhpValues();
    }

    private function assertCustomerNotCreated(KernelBrowser $client): void
    {
        $client->request('GET', self::NEW_CUSTOMER_PATH);

        $this->assertResponseStatusCodeSame(404);
    }

    private function content(KernelBrowser $client): string
    {
        return (string) $client->getResponse()->getContent();
    }
}
