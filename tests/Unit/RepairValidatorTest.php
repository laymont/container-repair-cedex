<?php

declare(strict_types=1);

namespace Laymont\Cedex\Tests\Unit;

use Laymont\Cedex\Domain\Services\RepairValidator;
use Laymont\Cedex\Domain\ValueObjects\DamageCode;
use Laymont\Cedex\Domain\ValueObjects\ComponentCode;
use Laymont\Cedex\Domain\ValueObjects\LocationCode;
use Laymont\Cedex\Domain\ValueObjects\RepairCode;
use Laymont\Cedex\Tests\TestCase;

it('validates a valid repair combination', function () {
    $validator = new RepairValidator();

    $damage = new DamageCode('BR');
    $component = new ComponentCode('FP');
    $repair = new RepairCode('RP');

    $isValid = $validator->validateCombination($damage, $component, $repair);

    expect($isValid)->toBeTrue();
});

it('validates a valid location for component', function () {
    $validator = new RepairValidator();

    $location = new LocationCode('L');
    $component = new ComponentCode('FP');

    $isValid = $validator->validateLocation($location, $component);

    expect($isValid)->toBeTrue();
});

it('validates a complete repair estimate', function () {
    $validator = new RepairValidator();

    $damage = new DamageCode('BR');
    $component = new ComponentCode('FP');
    $location = new LocationCode('L');
    $repair = new RepairCode('RP');

    $isValid = $validator->validateRepairEstimate($damage, $component, $location, $repair);

    expect($isValid)->toBeTrue();
});
