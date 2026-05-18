<?php

declare(strict_types=1);

test('package has valid composer.json')
    ->expect(json_decode(file_get_contents(__DIR__ . '/../composer.json'), true))
    ->not->toBeNull();

test('source directory exists')
    ->expect(file_exists(__DIR__ . '/../src/Rules'))
    ->toBeTrue();

test('all rules implement AbstractRector')
    ->expect(function () {
        $rules = glob(__DIR__ . '/../src/Rules/*Rector.php');
        foreach ($rules as $rule) {
            $content = file_get_contents($rule);
            if (!str_contains($content, 'extends AbstractRector')) {
                return false;
            }
        }
        return true;
    })->toBeTrue();
