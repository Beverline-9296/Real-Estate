<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Session;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Start the session
        $this->app->make('session.store')->start();
        
        // Generate CSRF token
        $this->app->make('session.store')->regenerateToken();
    }

    protected function tearDown(): void
    {
        // Clear the session
        $this->app->make('session.store')->flush();
        
        parent::tearDown();
    }

    protected function getCsrfToken()
    {
        return $this->app->make('session.store')->token();
    }
}
