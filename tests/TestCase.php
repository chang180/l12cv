<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Volt writes compiled components directly; ensure the worker-specific path exists.
        $this->app['files']->ensureDirectoryExists(config('view.compiled'));
    }
}
