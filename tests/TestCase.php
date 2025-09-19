<?php

namespace Tests;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    /**
     * Define hooks to migrate the database before and after each test.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Run seeds after migrations
        $this->seed(DatabaseSeeder::class);
    }
}
