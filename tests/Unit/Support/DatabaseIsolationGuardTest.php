<?php

namespace Tests\Unit\Support;

use RuntimeException;
use Tests\TestCase;

class DatabaseIsolationGuardTest extends TestCase
{
    public function test_it_rejects_a_persistent_database_configuration(): void
    {
        $this->app['config']->set('database.default', 'mysql');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('refusing to touch a persistent database');

        $this->assertDatabaseIsIsolated();
    }
}
