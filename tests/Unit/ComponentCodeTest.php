<?php

declare(strict_types=1);

namespace Laymont\Cedex\Tests\Unit;

use Laymont\Cedex\Domain\ValueObjects\ComponentCode;
use Laymont\Cedex\Domain\Exceptions\CedexValidationException;
use Laymont\Cedex\Tests\TestCase;

it('creates a valid component code', function () {
    $code = new ComponentCode('FP');

    expect($code->value())->toBe('FP');
});

it('normalizes component code to uppercase', function () {
    $code = new ComponentCode('fp');

    expect($code->value())->toBe('FP');
});

it('trims whitespace from component code', function () {
    $code = new ComponentCode('  FP  ');

    expect($code->value())->toBe('FP');
});

it('throws exception for invalid length', function () {
    new ComponentCode('F');
})->throws(CedexValidationException::class);

it('throws exception for non-alphabetic characters', function () {
    new ComponentCode('F1');
})->throws(CedexValidationException::class);

it('compares two component codes for equality', function () {
    $code1 = new ComponentCode('FP');
    $code2 = new ComponentCode('FP');
    $code3 = new ComponentCode('BP');

    expect($code1->equals($code2))->toBeTrue();
    expect($code1->equals($code3))->toBeFalse();
});

it('converts to string', function () {
    $code = new ComponentCode('FP');

    expect((string) $code)->toBe('FP');
});
