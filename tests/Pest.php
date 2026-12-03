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
| need to change it using the "pest()" function to bind a different classes or traits.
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

function something()
{
    // ..
}

/*
|--------------------------------------------------------------------------
| Flux Components Registration
|--------------------------------------------------------------------------
|
| Register Flux components for testing environment
|
*/

// Keep the default suite complete; TIA is explicitly requested by the test runner.
$coverageDriver = extension_loaded('pcov') && (bool) ini_get('pcov.enabled') ? 'pcov' : 'xdebug';
pest()->tia()
    ->defaultBranch('main')
    ->directory('.pest/tia/'.$coverageDriver)
    ->watch([
        'routes/**/*.php' => 'tests',
        'database/factories/**/*.php' => 'tests',
        'database/seeders/**/*.php' => 'tests',
        'resources/js/**/*' => 'tests',
        'resources/css/**/*' => 'tests',
        'package-lock.json' => 'tests',
    ]);
