<?php

declare(strict_types=1);

namespace App\Repository;

/**
 * Оборачивает низкоуровневые ошибки PDO/mysqli. Сообщение этого
 * исключения безопасно показывать пользователю: оно никогда не содержит
 * DSN, пароль или стек вызовов исходной ошибки (та лежит в $previous
 * и используется только для внутреннего логирования, если оно нужно).
 */
final class RepositoryException extends \RuntimeException
{
}
