<?php

declare(strict_types=1);

namespace Laymont\Cedex\DTOs;

use Laymont\Cedex\Domain\ValueObjects\DamageCode;
use Laymont\Cedex\Domain\ValueObjects\ComponentCode;
use Laymont\Cedex\Domain\ValueObjects\LocationCode;
use Laymont\Cedex\Domain\ValueObjects\RepairCode;

/**
 * Data Transfer Object for repair estimates.
 * Encapsulates repair data for type-safe transfer between layers.
 */
readonly class RepairEstimateDTO
{
    public function __construct(
        public DamageCode $damageCode,
        public ComponentCode $componentCode,
        public LocationCode $locationCode,
        public RepairCode $repairCode,
        public string $description = '',
        public float $estimatedCost = 0.0,
        public string $currency = 'USD'
    ) {}

    /**
     * Create DTO from array data.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            new DamageCode($data['damage_code']),
            new ComponentCode($data['component_code']),
            new LocationCode($data['location_code']),
            new RepairCode($data['repair_code']),
            $data['description'] ?? '',
            $data['estimated_cost'] ?? 0.0,
            $data['currency'] ?? 'USD'
        );
    }

    /**
     * Convert DTO to array.
     */
    public function toArray(): array
    {
        return [
            'damage_code' => $this->damageCode->value(),
            'component_code' => $this->componentCode->value(),
            'location_code' => $this->locationCode->value(),
            'repair_code' => $this->repairCode->value(),
            'description' => $this->description,
            'estimated_cost' => $this->estimatedCost,
            'currency' => $this->currency,
        ];
    }
}
