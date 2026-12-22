<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function invalidString(
    string $fieldName,
    int $min = 2,
    int $max = 100,
    bool $required = true
): array {
    $cases = [
        "too short {$fieldName}" => [[$fieldName => str_repeat('a', $min - 1)]],
        "too long {$fieldName}" => [[$fieldName => str_repeat('a', $max + 1)]],
    ];

    if ($required) {
        $cases["empty {$fieldName}"] = [[$fieldName => null]];
    }

    return $cases;
}

function invalidArabicString(
    string $fieldName = 'name_ar',
    int $min = 2,
    int $max = 100,
    bool $required = true
): array {
    $cases = [
        "too short {$fieldName}" => [
            [$fieldName => str_repeat('ع', $min - 1)],
        ],
        "too long {$fieldName}" => [
            [$fieldName => str_repeat('ع', $max + 1)],
        ],
        "English characters in {$fieldName}" => [
            [$fieldName => 'English'],
        ],
        "numbers in {$fieldName}" => [
            [$fieldName => 'عربي123'],
        ],
        "special characters in {$fieldName}" => [
            [$fieldName => 'عربي@'],
        ],
    ];

    if ($required) {
        $cases["empty {$fieldName}"] = [[$fieldName => null]];
    }

    return $cases;
}
function invalidEnglishString(
    string $fieldName = 'name_en',
    int $min = 2,
    int $max = 100,
    bool $required = true
): array {
    $cases = [
        "too short {$fieldName}" => [
            [$fieldName => str_repeat('a', $min - 1)],
        ],
        "too long {$fieldName}" => [
            [$fieldName => str_repeat('a', $max + 1)],
        ],
        "English characters in {$fieldName}" => [
            [$fieldName => 'عربي'],
        ],
        "numbers in {$fieldName}" => [
            [$fieldName => 'English123'],
        ],
        "special characters in {$fieldName}" => [
            [$fieldName => 'English@'],
        ],
    ];

    if ($required) {
        $cases["empty {$fieldName}"] = [[$fieldName => null]];
    }

    return $cases;
}

function invalidForeignId(
    string $fieldName,
    mixed $notInteger = 'a',
    int $notExisting = PHP_INT_MAX,
    bool $required = true
): array {
    $cases = [
        "{$fieldName} is not integer" => [[$fieldName => $notInteger]],
        "{$fieldName} does not exist" => [[$fieldName => $notExisting]],
    ];

    if ($required) {
        $cases["empty {$fieldName}"] = [[$fieldName => null]];
    }

    return $cases;
}
