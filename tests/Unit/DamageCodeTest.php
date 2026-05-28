<?php

declare(strict_types=1);

namespace Laymont\Cedex\Tests\Unit;

use Laymont\Cedex\Domain\ValueObjects\DamageCode;
use Laymont\Cedex\Domain\Exceptions\CedexValidationException;
use Laymont\Cedex\Tests\TestCase;

it('creates a valid damage code', function () {
    $code = new DamageCode('BR');

    expect($code->value())->toBe('BR');
});

it('normalizes damage code to uppercase', function () {
    $code = new DamageCode('br');

    expect($code->value())->toBe('BR');
});

it('trims whitespace from damage code', function () {
    $code = new DamageCode('  BR  ');

    expect($code->value())->toBe('BR');
});

it('throws exception for invalid length', function () {
    new DamageCode('B');
})->throws(CedexValidationException::class);

it('throws exception for non-alphabetic characters', function () {
    new DamageCode('B1');
})->throws(CedexValidationException::class);

it('compares two damage codes for equality', function () {
    $code1 = new DamageCode('BR');
    $code2 = new DamageCode('BR');
    $code3 = new DamageCode('CR');

    expect($code1->equals($code2))->toBeTrue();
    expect($code1->equals($code3))->toBeFalse();
});

it('converts to string', function () {
    $code = new DamageCode('BR');

    expect((string) $code)->toBe('BR');
});
