<?php

declare(strict_types=1);

namespace App\Domain;

use RuntimeException;

final class InvalidDeploymentTransition extends RuntimeException
{
    /**
     * @param list<string> $errors
     */
    public function __construct(
        private readonly array $errors,
    ) {
        parent::__construct(implode(' ', $errors));
    }

    /**
     * @return list<string>
     */
    public function errors(): array
    {
        return $this->errors;
    }
}
