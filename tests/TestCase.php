<?php

namespace App\Tests;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Mail;
use RonasIT\AutoDoc\Traits\AutoDocTestCaseTrait;
use App\Tests\Support\Traits\FixturesTestTrait;

abstract class TestCase extends BaseTestCase
{
    use AutoDocTestCaseTrait, RefreshDatabase, FixturesTestTrait;

    protected string $token;
    protected string $testCreate = '2023-01-01 11:11:11';
    protected string $testNow = '2024-12-24 11:11:11';
    protected static bool $isJwtGuard;
    protected bool $seed = true;
    protected bool $globalExportMode = false;

    protected User $admin;
    protected User $user;

    protected function setUp(): void
    {
        Carbon::setTestNow(Carbon::parse($this->testCreate));

        parent::setUp();

        $this->prepareSequences();

        Carbon::setTestNow(Carbon::parse($this->testNow));

        Mail::fake();

        $defaultGuard = config('auth.defaults.guard');

        self::$isJwtGuard = config("auth.guards.$defaultGuard.driver") === 'jwt';

        $this->admin = User::find(1);
        $this->user = User::find(2);
    }
}
