<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class LoggingTest extends TestCase
{
    public function testLogging()
    {
        Log::info("Hello Info"); // default masuk ke channel stack
        Log::warning("Hello Warning");
        Log::error("Hello Error");
        Log::critical("Hello Critical");

        self::assertTrue(true);
    }

    public function testContext()
    {
        Log::info("Hello Info", ['name' => 'irfan']);
        Log::info("Hello Info", ['name' => 'irfan']);
        Log::info("Hello Info", ['name' => 'irfan']);

        self::assertTrue(true);
    }

    public function testWithContext()
    {
        Log::withContext(['name' => 'irfan']);
        Log::info("Hello Info");
        Log::info("Hello Info");
        Log::info("Hello Info");

        self::assertTrue(true);
    }

    public function testChannel()
    {
        $slackLogger = Log::channel('slack');
        $slackLogger->error("Hello Slack");

        Log::info("Hello Laravel"); // kirim ke default channel

        self::assertTrue(true);
    }

    public function testFileHandler()
    {
        $fileLogger = Log::channel('file');
        $fileLogger->info("Hello Info");
        $fileLogger->warning("Hello Warning");
        $fileLogger->error("Hello Error");
        $fileLogger->critical("Hello Critical");

        self::assertTrue(true);
    }
}
