<?php

declare(strict_types=1);

namespace Laymont\Cedex\Domain\Exceptions;

use Exception;

final class CedexValidationException extends Exception
{
    public static function invalidDamageCode(string $code): self
    {
        return new self("Invalid damage code: {$code}. Must be a valid ISO 9897 Annex D code.");
    }

    public static function invalidComponentCode(string $code): self
    {
        return new self("Invalid component code: {$code}. Must be a valid ISO 9897 Annex I code.");
    }

    public static function invalidLocationCode(string $code): self
    {
        return new self("Invalid location code: {$code}. Must be a valid ISO 9897 Annex C code.");
    }

    public static function invalidRepairCode(string $code): self
    {
        return new self("Invalid repair code: {$code}. Must be a valid ISO 9897 Annex F code.");
    }

    public static function invalidCombination(string $damage, string $component, string $repair): self
    {
        return new self("Invalid combination: Damage {$damage} cannot be applied to Component {$component} with Repair {$repair} according to ISO 9897.");
    }

    public static function invalidLocationForComponent(string $location, string $component): self
    {
        return new self("Invalid location: Location {$location} is not applicable to Component {$component} according to ISO 9897.");
    }
}
