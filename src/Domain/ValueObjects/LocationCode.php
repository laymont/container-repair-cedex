<?php

declare(strict_types=1);

namespace Laymont\Cedex\Domain\ValueObjects;

use Laymont\Cedex\Domain\Exceptions\CedexValidationException;

/**
 * Value Object for ISO 9897 Annex C Location Codes.
 * Represents a location code for damage identification (e.g., 'L' for Left side).
 */
readonly class LocationCode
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

        if (strlen($normalized) < 1 || strlen($normalized) > 3) {
            throw CedexValidationException::invalidLocationCode($code);
        }

        if (! ctype_alpha($normalized)) {
            throw CedexValidationException::invalidLocationCode($code);
        }
    }

    public function value(): string
    {
        return $this->code;
    }

    public function equals(LocationCode $other): bool
    {
        return $this->code === $other->code;
    }

    public function __toString(): string
    {
        return $this->code;
    }
}
