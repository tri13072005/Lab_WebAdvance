<?php

namespace App\Exceptions;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;

/**
 * A safe, client-facing conflict raised when an order is not in a processable state.
 */
final class OrderCannotBeProcessedException extends RuntimeException
{
    public const ERROR_CODE = 'ORDER_CANNOT_BE_PROCESSED';

    public const HTTP_STATUS = 409;

    public const PUBLIC_MESSAGE = 'This order cannot be processed in its current state.';

    public function __construct(public readonly int|string $orderId)
    {
        parent::__construct(self::PUBLIC_MESSAGE);
    }

    /**
     * Write only stable, non-secret business context; do not send the exception
     * message or stack trace to external services.
     *
     * @return array<string, int|string>
     */
    public function context(): array
    {
        return [
            'error_code' => self::ERROR_CODE,
            'order_id' => $this->safeOrderReference(),
        ];
    }

    private function safeOrderReference(): int|string
    {
        if (is_int($this->orderId)) {
            return $this->orderId;
        }

        return preg_match('/\A[a-zA-Z0-9][a-zA-Z0-9._-]{0,63}\z/D', $this->orderId) === 1
            ? $this->orderId
            : '[INVALID_ORDER_REFERENCE]';
    }

    /**
     * Laravel treats a custom report method as the complete reporting action.
     */
    public function report(): void
    {
        $context = $this->context();

        if (app()->bound('request')) {
            $requestId = request()->attributes->get('request_id');

            if (is_string($requestId) && $requestId !== '') {
                $context['request_id'] = $requestId;
            }
        }

        Log::warning('Order could not be processed.', $context);
    }

    /**
     * Render a safe response without exposing internal exception details.
     */
    public function render(Request $request): Response
    {
        $requestId = $request->attributes->get('request_id');
        $wantsJson = $request->expectsJson() || $request->is('api/*');

        if ($wantsJson) {
            return response()->json([
                'code' => self::ERROR_CODE,
                'message' => self::PUBLIC_MESSAGE,
                'request_id' => $requestId,
            ], self::HTTP_STATUS);
        }

        $reference = is_string($requestId) && $requestId !== ''
            ? '<p>Reference: '.htmlspecialchars($requestId, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</p>'
            : '';

        $html = '<!doctype html><html lang="en"><head><meta charset="utf-8">'
            .'<meta name="viewport" content="width=device-width, initial-scale=1">'
            .'<title>Order cannot be processed</title></head><body><main>'
            .'<h1>Order cannot be processed</h1><p>'.self::PUBLIC_MESSAGE.'</p>'
            .$reference.'</main></body></html>';

        return response($html, self::HTTP_STATUS, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }
}
