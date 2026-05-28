<?php

declare(strict_types=1);

namespace Laymont\Cedex\Tests\Unit;

use Laymont\Cedex\Actions\ValidateRepairEstimate;
use Laymont\Cedex\DTOs\RepairEstimateDTO;
use Laymont\Cedex\Domain\ValueObjects\DamageCode;
use Laymont\Cedex\Domain\ValueObjects\ComponentCode;
use Laymont\Cedex\Domain\ValueObjects\LocationCode;
use Laymont\Cedex\Domain\ValueObjects\RepairCode;
use Laymont\Cedex\Tests\TestCase;

it('validates a valid repair estimate', function () {
    $action = new ValidateRepairEstimate();

    $estimate = new RepairEstimateDTO(
        new DamageCode('BR'),
        new ComponentCode('FP'),
        new LocationCode('L'),
        new RepairCode('RP'),
        'Front panel broken',
        150.0,
        'USD'
    );

    $result = $action->execute($estimate);

    expect($result['valid'])->toBeTrue();
    expect($result['errors'])->toBeEmpty();
});

it('creates estimate from array', function () {
    $data = [
        'damage_code' => 'BR',
        'component_code' => 'FP',
        'location_code' => 'L',
        'repair_code' => 'RP',
        'description' => 'Front panel broken',
        'estimated_cost' => 150.0,
        'currency' => 'USD',
    ];

    $estimate = RepairEstimateDTO::fromArray($data);

    expect($estimate->damageCode->value())->toBe('BR');
    expect($estimate->componentCode->value())->toBe('FP');
    expect($estimate->locationCode->value())->toBe('L');
    expect($estimate->repairCode->value())->toBe('RP');
    expect($estimate->description)->toBe('Front panel broken');
    expect($estimate->estimatedCost)->toBe(150.0);
    expect($estimate->currency)->toBe('USD');
});

it('converts estimate to array', function () {
    $estimate = new RepairEstimateDTO(
        new DamageCode('BR'),
        new ComponentCode('FP'),
        new LocationCode('L'),
        new RepairCode('RP'),
        'Front panel broken',
        150.0,
        'USD'
    );

    $array = $estimate->toArray();

    expect($array['damage_code'])->toBe('BR');
    expect($array['component_code'])->toBe('FP');
    expect($array['location_code'])->toBe('L');
    expect($array['repair_code'])->toBe('RP');
    expect($array['description'])->toBe('Front panel broken');
    expect($array['estimated_cost'])->toBe(150.0);
    expect($array['currency'])->toBe('USD');
});
