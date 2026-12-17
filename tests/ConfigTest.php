<?php

namespace MichaelJennings\RefreshDatabase\Tests;

use MichaelJennings\RefreshDatabase\Config;
use MichaelJennings\RefreshDatabase\Tests\Concerns\GeneratesConfig;

class ConfigTest extends TestCase
{
    use GeneratesConfig;

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_dynamically_calls_a_method()
    {
        $config = app(Config::class);

        $this->assertTrue($config->shouldDumpDatabase());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_dynamically_calls_a_static_method()
    {
        $this->assertTrue(Config::shouldDumpDatabase());
    }
}