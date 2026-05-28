<?php

declare(strict_types=1);

namespace Laymont\Cedex\Repositories;

use Laymont\Cedex\Domain\ValueObjects\DamageCode;
use Laymont\Cedex\Domain\Exceptions\CedexValidationException;

/**
 * Repository for ISO 9897 Annex D Damage Codes.
 * Loads damage codes from immutable JSON data.
 */
final class DamageCodeRepository
{
    private array $codes;

    public function __construct()
    {
        $this->codes = $this->loadCodes();
    }

    /**
     * Load damage codes from JSON file.
     */
    private function loadCodes(): array
    {
        $path = __DIR__.'/../Data/damage_codes.json';

        if (! file_exists($path)) {
            return [];
        }

        $data = json_decode(file_get_contents($path), true);

        return $data ?? [];
    }

    /**
     * Check if a damage code exists.
     */
    public function exists(string $code): bool
    {
        return isset($this->codes[strtoupper($code)]);
    }

    /**
     * Get damage code description.
     */
    public function getDescription(string $code): string
    {
        $upperCode = strtoupper($code);

        if (! isset($this->codes[$upperCode])) {
            throw CedexValidationException::invalidDamageCode($code);
        }

        return $this->codes[$upperCode]['description'] ?? '';
    }

    /**
     * Get all damage codes.
     */
    public function all(): array
    {
        return $this->codes;
    }
}
