<?php

declare(strict_types=1);

namespace Laymont\Cedex\Domain\ValueObjects;

use Laymont\Cedex\Domain\Exceptions\CedexValidationException;

/**
 * Value Object for ISO 9897 Annex D Damage Codes.
 * Represents a two-character damage code (e.g., 'BR' for Broken).
 */
readonly class DamageCode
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
            throw CedexValidationException::invalidDamageCode($code);
        }

        if (! ctype_alpha($normalized)) {
            throw CedexValidationException::invalidDamageCode($code);
        }
    }

    public function value(): string
    {
        return $this->code;
    }

    public function equals(DamageCode $other): bool
    {
        return $this->code === $other->code;
    }

    public function __toString(): string
    {
        return $this->code;
    }
}
