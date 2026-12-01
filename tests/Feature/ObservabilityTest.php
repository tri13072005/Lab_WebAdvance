<?php

namespace Tests\Feature;

use App\Exceptions\OrderCannotBeProcessedException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Laravel\Telescope\Watchers;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class ObservabilityTest extends TestCase
{
    public function test_request_id_is_returned_for_normal_responses_and_invalid_values_are_replaced(): void
    {
        $this->get('/up', ['X-Request-ID' => 'trace-2026-42'])
            ->assertOk()
            ->assertHeader('X-Request-ID', 'trace-2026-42');

        $response = $this->get('/up', ['X-Request-ID' => 'bad request id']);

        $response->assertOk();
        $this->assertMatchesRegularExpression(
            '/\A[0-9a-f-]{36}\z/i',
            (string) $response->headers->get('X-Request-ID'),
        );
    }

    public function test_order_conflict_exception_renders_safe_json_and_logs_request_context(): void
    {
        Route::get('/__observability/order-conflict', function () {
            throw new OrderCannotBeProcessedException(742);
        });

        Log::spy();

        $this->getJson('/__observability/order-conflict', ['X-Request-ID' => 'order-ref-742'])
            ->assertStatus(OrderCannotBeProcessedException::HTTP_STATUS)
            ->assertExactJson([
                'code' => OrderCannotBeProcessedException::ERROR_CODE,
                'message' => OrderCannotBeProcessedException::PUBLIC_MESSAGE,
                'request_id' => 'order-ref-742',
            ])
            ->assertHeader('X-Request-ID', 'order-ref-742');

        Log::shouldHaveReceived('warning')
            ->once()
            ->with('Order could not be processed.', Mockery::on(
                fn (array $context): bool => $context['error_code'] === OrderCannotBeProcessedException::ERROR_CODE
                    && $context['order_id'] === 742
                    && $context['request_id'] === 'order-ref-742',
            ));
    }

    public function test_order_conflict_exception_renders_a_safe_html_response(): void
    {
        Route::get('/__observability/order-conflict', function () {
            throw new OrderCannotBeProcessedException(743);
        });

        $this->get('/__observability/order-conflict', ['X-Request-ID' => 'web-ref-743'])
            ->assertStatus(OrderCannotBeProcessedException::HTTP_STATUS)
            ->assertHeader('X-Request-ID', 'web-ref-743')
            ->assertSeeText('Order cannot be processed')
            ->assertSeeText('Reference: web-ref-743');
    }

    public function test_default_log_stack_redacts_sensitive_context_and_inline_credentials(): void
    {
        $path = storage_path('logs/observability-'.bin2hex(random_bytes(8)));
        config([
            'logging.channels.daily.path' => $path,
            'logging.channels.stack.channels' => ['daily'],
        ]);
        Log::forgetChannel('single');
        Log::forgetChannel('daily');
        Log::forgetChannel('stack');

        try {
            Log::channel('stack')->warning('callback?token=private-token', [
                'password' => 'correct-horse',
                'headers' => ['Authorization' => 'Bearer top-secret'],
                'exception' => new RuntimeException('request token=exception-secret'),
                'safe_value' => 'kept for troubleshooting',
            ]);

            $files = glob($path.'-*') ?: [];

            $this->assertCount(1, $files);

            $contents = file_get_contents($files[0]);

            $this->assertIsString($contents);
            $this->assertStringContainsString('[REDACTED]', $contents);
            $this->assertStringContainsString('kept for troubleshooting', $contents);
            $this->assertStringNotContainsString('private-token', $contents);
            $this->assertStringNotContainsString('correct-horse', $contents);
            $this->assertStringNotContainsString('top-secret', $contents);
            $this->assertStringNotContainsString('exception-secret', $contents);
        } finally {
            Log::forgetChannel('single');
            Log::forgetChannel('daily');
            Log::forgetChannel('stack');

            foreach (glob($path.'-*') ?: [] as $file) {
                unlink($file);
            }
        }
    }

    public function test_telescope_sensitive_watchers_are_disabled_by_default_in_tests(): void
    {
        $watchers = config('telescope.watchers');

        $this->assertFalse(config('telescope.enabled'));
        $this->assertFalse($watchers[Watchers\RequestWatcher::class]['enabled']);
        $this->assertFalse($watchers[Watchers\QueryWatcher::class]['enabled']);
        $this->assertFalse($watchers[Watchers\LogWatcher::class]['enabled']);
        $this->assertFalse($watchers[Watchers\ExceptionWatcher::class]);
        $this->assertTrue($watchers[Watchers\GateWatcher::class]['enabled']);
        $this->assertTrue($watchers[Watchers\ViewWatcher::class]);
    }
}
