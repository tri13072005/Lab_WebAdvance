<?php

namespace Tests\Unit\Services;

use App\Services\UserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Tests\TestCase;

class UserServiceTest extends TestCase
{
    use RefreshDatabase;

    private UserService $userService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userService = new UserService;
    }

    public function test_it_reads_the_user_id_from_the_session(): void
    {
        $userId = (string) Str::uuid();
        Session::put('user_id', $userId);

        $this->assertSame($userId, $this->userService->getUserIdFromSession());
    }

    public function test_it_keeps_the_user_id_when_the_session_id_is_regenerated(): void
    {
        $userId = (string) Str::uuid();
        Session::put('user_id', $userId);

        $this->assertSame($userId, $this->userService->getUserIdFromSession());

        Session::regenerate();

        $this->assertSame($userId, $this->userService->getUserIdFromSession());
    }

    public function test_it_creates_a_new_user_id_after_the_session_is_flushed(): void
    {
        $oldUserId = $this->userService->getUserIdFromSession();

        Session::flush();

        $this->assertNotSame($oldUserId, $this->userService->getUserIdFromSession());
    }
}
