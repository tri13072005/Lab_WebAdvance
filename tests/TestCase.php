<?php

namespace Tests;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;
use Tests\Support\CoffeeFixtures;

abstract class TestCase extends BaseTestCase
{
    use CoffeeFixtures;

    public function createApplication()
    {
        foreach ([
            'APP_ENV' => 'testing',
            'APP_KEY' => 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=',
            'DB_CONNECTION' => 'sqlite',
            'DB_DATABASE' => ':memory:',
            'DB_URL' => '',
            'CACHE_STORE' => 'array',
            'MAIL_MAILER' => 'array',
            'QUEUE_CONNECTION' => 'sync',
            'SESSION_DRIVER' => 'array',
            'TELESCOPE_ENABLED' => 'false',
        ] as $name => $value) {
            putenv($name.'='.$value);
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }

        $app = parent::createApplication();

        // Config cache may contain the local MySQL connection and ignores env
        // changes made by PHPUnit. Set the isolated test config before any
        // database trait can connect or run migrations.
        $app['config']->set('app.env', 'testing');
        $app['config']->set('app.key', 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=');
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite.database', ':memory:');
        $app['config']->set('database.connections.sqlite.url', null);
        $app['config']->set('cache.default', 'array');
        $app['config']->set('mail.default', 'array');
        $app['config']->set('queue.default', 'sync');
        $app['config']->set('session.driver', 'array');

        $connection = $app['config']->get('database.default');
        $database = $app['config']->get('database.connections.sqlite.database');

        if ($connection !== 'sqlite' || $database !== ':memory:') {
            throw new RuntimeException(sprintf(
                'Refusing to boot database tests with connection [%s] and SQLite database [%s]; expected sqlite :memory:.',
                $connection,
                $database,
            ));
        }

        return $app;
    }

    protected function setUpTraits()
    {
        $traits = class_uses_recursive(static::class);
        $usesDatabase = array_intersect($traits, [
            RefreshDatabase::class,
            DatabaseMigrations::class,
            DatabaseTransactions::class,
            DatabaseTruncation::class,
        ]) !== [];

        if ($usesDatabase) {
            $this->assertDatabaseIsIsolated();
        }

        return parent::setUpTraits();
    }

    protected function assertDatabaseIsIsolated(): void
    {
        if (
            $this->app['config']->get('database.default') !== 'sqlite'
            || $this->app['config']->get('database.connections.sqlite.database') !== ':memory:'
        ) {
            throw new RuntimeException(
                'Database tests require DB_CONNECTION=sqlite and DB_DATABASE=:memory:; refusing to touch a persistent database.'
            );
        }
    }
}
