<?php

declare(strict_types=1);

namespace App\Http;

final class Response
{
    public function __construct(
        private readonly string $body,
        private readonly int $statusCode = 200,
        private readonly string $contentType = 'text/html; charset=UTF-8'
    ) {
    }

    public function send(): void
    {
        http_response_code($this->statusCode);

        header('Content-Type: ' . $this->contentType);

        echo $this->body;
    }

    public static function html(
        string $html,
        int $statusCode = 200
    ): self {
        return new self(
            $html,
            $statusCode,
            'text/html; charset=UTF-8'
        );
    }

    public static function json(
        array $data,
        int $statusCode = 200
    ): self {
        return new self(
            json_encode(
                $data,
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
            ),
            $statusCode,
            'application/json; charset=UTF-8'
        );
    }
}