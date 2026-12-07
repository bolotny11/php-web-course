<?php

declare(strict_types=1);

namespace App\Service;

use App\Domain\CustomerData;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

final class CustomerService
{
    /** Поля, по которым разрешена сортировка. */
    public const SORTABLE_FIELDS = ['name', 'email'];

    public function __construct(
        #[Autowire('%kernel.project_dir%/var/customers_%kernel.environment%.json')]
        private readonly string $storagePath,
    ) {
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function findAll(): array
    {
        return $this->load();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function search(string $query = '', string $sort = ''): array
    {
        $items = $this->load();

        if ($query !== '') {
            $items = array_values(array_filter(
                $items,
                static function (array $customer) use ($query): bool {
                    foreach (['name', 'email', 'company'] as $field) {
                        if (mb_stripos((string) $customer[$field], $query) !== false) {
                            return true;
                        }
                    }

                    return false;
                }
            ));
        }

        if (in_array($sort, self::SORTABLE_FIELDS, true)) {
            usort(
                $items,
                static fn (array $a, array $b): int => mb_strtolower((string) $a[$sort]) <=> mb_strtolower((string) $b[$sort])
            );
        }

        return $items;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        foreach ($this->load() as $customer) {
            if ($customer['id'] === $id) {
                return $customer;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    public function create(CustomerData $data): array
    {
        $items = $this->load();
        $id = $items === [] ? 1 : max(array_column($items, 'id')) + 1;

        $customer = ['id' => $id] + $data->toArray();
        $items[] = $customer;
        $this->save($items);

        return $customer;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function update(int $id, CustomerData $data): ?array
    {
        $items = $this->load();

        foreach ($items as $index => $customer) {
            if ($customer['id'] === $id) {
                $items[$index] = ['id' => $id] + $data->toArray();
                $this->save($items);

                return $items[$index];
            }
        }

        return null;
    }

    /**
     * @return array<int, string>
     */
    public function namesById(): array
    {
        $names = [];

        foreach ($this->load() as $customer) {
            $names[$customer['id']] = (string) $customer['name'];
        }

        return $names;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function load(): array
    {
        if (!is_file($this->storagePath)) {
            return $this->defaults();
        }

        $content = (string) file_get_contents($this->storagePath);

        return json_decode($content, true, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * @param list<array<string, mixed>> $items
     */
    private function save(array $items): void
    {
        $directory = dirname($this->storagePath);

        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        file_put_contents(
            $this->storagePath,
            json_encode($items, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR),
            LOCK_EX
        );
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function defaults(): array
    {
        return [
            ['id' => 1, 'name' => 'Анна Смирнова', 'email' => 'anna@example.com', 'phone' => '+7 900 000-00-01', 'company' => '', 'comment' => 'Любит оверсайз, размер M.'],
            ['id' => 2, 'name' => 'Дмитрий Орлов', 'email' => 'dmitry@example.com', 'phone' => '+7 900 000-00-02', 'company' => 'ООО «Орлов и партнёры»', 'comment' => 'Корпоративная одежда с логотипом.'],
            ['id' => 3, 'name' => 'Мария Белова', 'email' => 'maria@example.com', 'phone' => '+7 900 000-00-03', 'company' => '', 'comment' => 'Шьём по меркам, две примерки.'],
            ['id' => 4, 'name' => 'Студия «Контур»', 'email' => 'contour@example.com', 'phone' => '+7 900 000-00-04', 'company' => 'Студия «Контур»', 'comment' => 'Партии для команды.'],
            ['id' => 5, 'name' => 'Сергей Волков', 'email' => 'sergey@example.com', 'phone' => '', 'company' => '', 'comment' => ''],
        ];
    }
}
