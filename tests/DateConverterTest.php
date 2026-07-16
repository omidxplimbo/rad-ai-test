<?php

use Rad\Test\DateConverter;

test('converts gregorian date to shamsi', function () {
    $result = DateConverter::toShamsi('2024-01-01');
    expect($result)->toStartWith('1402');
});

test('converts date with slash separator', function () {
    $result = DateConverter::toShamsi('2024/03/15');
    expect($result)->toContain('1402');
});

test('converts shamsi date to gregorian', function () {
    $result = DateConverter::toGregorian('1402-10-11');
    expect($result)->toStartWith('2024');
});

test('throws exception for invalid date', function () {
    DateConverter::toShamsi('invalid-date');
})->throws(\Exception::class);

test('handles persian numbers', function () {
    $result = DateConverter::toShamsi('۲۰۲۴-۰۱-۰۱');
    expect($result)->toStartWith('1402');
});
