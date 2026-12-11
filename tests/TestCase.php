<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        $connection = $_SERVER['DB_CONNECTION'] ?? getenv('DB_CONNECTION') ?: null;
        $database = $_SERVER['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: null;

        if ($connection !== 'sqlite' || $database !== ':memory:') {
            throw new RuntimeException('Tests must run on the in-memory SQLite database. Check phpunit.xml.');
        }

        parent::setUp();
    }
}
