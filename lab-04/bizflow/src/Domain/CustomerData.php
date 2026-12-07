<?php

declare(strict_types=1);

namespace App\Domain;

use Symfony\Component\Validator\Constraints as Assert;

final class CustomerData
{
    public const NAME_MIN_LENGTH = 2;
    public const NAME_MAX_LENGTH = 100;
    public const EMAIL_MAX_LENGTH = 180;
    public const PHONE_MAX_LENGTH = 30;
    public const COMPANY_MAX_LENGTH = 120;
    public const COMMENT_MAX_LENGTH = 500;

    #[Assert\NotBlank(message: 'Укажите имя клиента.')]
    #[Assert\Length(
        min: self::NAME_MIN_LENGTH,
        max: self::NAME_MAX_LENGTH,
        minMessage: 'Имя слишком короткое: минимум {{ limit }} симв.',
        maxMessage: 'Имя слишком длинное: максимум {{ limit }} симв.',
    )]
    public ?string $name = null;

    #[Assert\NotBlank(message: 'Укажите email.')]
    #[Assert\Email(message: 'Укажите корректный email.')]
    #[Assert\Length(
        max: self::EMAIL_MAX_LENGTH,
        maxMessage: 'Email слишком длинный: максимум {{ limit }} симв.',
    )]
    public ?string $email = null;

    #[Assert\Length(
        max: self::PHONE_MAX_LENGTH,
        maxMessage: 'Телефон слишком длинный: максимум {{ limit }} симв.',
    )]
    public ?string $phone = null;

    #[Assert\Length(
        max: self::COMPANY_MAX_LENGTH,
        maxMessage: 'Название компании слишком длинное: максимум {{ limit }} симв.',
    )]
    public ?string $company = null;

    #[Assert\Length(
        max: self::COMMENT_MAX_LENGTH,
        maxMessage: 'Комментарий слишком длинный: максимум {{ limit }} симв.',
    )]
    public ?string $comment = null;

    /**
     * @return array{name: string, email: string, phone: string, company: string, comment: string}
     */
    public function toArray(): array
    {
        return [
            'name' => (string) $this->name,
            'email' => (string) $this->email,
            'phone' => (string) $this->phone,
            'company' => (string) $this->company,
            'comment' => (string) $this->comment,
        ];
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromArray(array $row): self
    {
        $data = new self();
        $data->name = (string) $row['name'];
        $data->email = (string) $row['email'];
        $data->phone = (string) $row['phone'];
        $data->company = (string) $row['company'];
        $data->comment = (string) $row['comment'];

        return $data;
    }
}
