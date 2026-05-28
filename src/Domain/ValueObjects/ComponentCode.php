<?php

declare(strict_types=1);

namespace Laymont\Cedex\Domain\ValueObjects;

use Laymont\Cedex\Domain\Exceptions\CedexValidationException;

/**
 * Value Object for ISO 9897 Annex I Component Codes.
 * Represents a two-character component code (e.g., 'FP' for Front Panel).
 */
readonly class ComponentCode
{
    private string $code;

    public function __construct(string $code)
    {
        $this->validate($code);
        $this->code = strtoupper(trim($code));
    }

    private function validate(string $code): void
    {
        $normalized = strtoupper(trim($code));

        if (strlen($normalized) !== 2) {
            throw CedexValidationException::invalidComponentCode($code);
        }

        if (! ctype_alpha($normalized)) {
            throw CedexValidationException::invalidComponentCode($code);
        }
    }

    public function value(): string
    {
        return $this->code;
    }

    public function equals(ComponentCode $other): bool
    {
        return $this->code === $other->code;
    }

    public function __toString(): string
    {
        return $this->code;
    }
}
