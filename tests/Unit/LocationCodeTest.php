<?php

declare(strict_types=1);

namespace Laymont\Cedex\Tests\Unit;

use Laymont\Cedex\Domain\ValueObjects\LocationCode;
use Laymont\Cedex\Domain\Exceptions\CedexValidationException;
use Laymont\Cedex\Tests\TestCase;

it('creates a valid location code', function () {
    $code = new LocationCode('L');

    expect($code->value())->toBe('L');
});

it('normalizes location code to uppercase', function () {
    $code = new LocationCode('l');

    expect($code->value())->toBe('L');
});

it('trims whitespace from location code', function () {
    $code = new LocationCode('  L  ');

    expect($code->value())->toBe('L');
});

it('accepts multi-character location codes', function () {
    $code = new LocationCode('LF');

    expect($code->value())->toBe('LF');
});

it('throws exception for empty string', function () {
    new LocationCode('');
})->throws(CedexValidationException::class);

it('throws exception for too long code', function () {
    new LocationCode('LONG');
})->throws(CedexValidationException::class);

it('throws exception for non-alphabetic characters', function () {
    new LocationCode('L1');
})->throws(CedexValidationException::class);

it('compares two location codes for equality', function () {
    $code1 = new LocationCode('L');
    $code2 = new LocationCode('L');
    $code3 = new LocationCode('R');

    expect($code1->equals($code2))->toBeTrue();
    expect($code1->equals($code3))->toBeFalse();
});

it('converts to string', function () {
    $code = new LocationCode('L');

    expect((string) $code)->toBe('L');
});
