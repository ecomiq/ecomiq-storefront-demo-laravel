<?php

namespace App\Ecomiq;

use RuntimeException;
use Throwable;

final class ApiError extends RuntimeException
{
    public function __construct(
        public readonly ?int $status,
        public readonly ?string $problemCode = null,
        public readonly array $fieldErrors = [],
        string $message = '',
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }

    public function isRejection(): bool
    {
        return $this->status !== null && $this->status < 500;
    }

    public function isCartGone(): bool
    {
        return in_array($this->problemCode, ['Carts.NotFound', 'Carts.NotActive'], true);
    }

    public function fields(): array
    {
        return array_keys($this->fieldErrors);
    }
}
