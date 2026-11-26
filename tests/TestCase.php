<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Mỗi test chạy trên database sạch (SQLite in-memory theo phpunit.xml).
     */
    use \Illuminate\Foundation\Testing\RefreshDatabase;
}
