<?php

namespace App\Logging;

use DateTimeInterface;
use Monolog\LogRecord;
use Stringable;
use Throwable;

/**
 * Best-effort redaction for structured log context and common inline credentials.
 * Callers must still avoid putting secrets into free-form messages.
 */
final class RedactSensitiveData
{
    private const REDACTED = '[REDACTED]';

    private const SENSITIVE_KEY = '/(?:pass(?:word|phrase)?|secret|token|api[_-]?key|authorization|cookie|set-cookie|credit[_-]?card|card[_-]?(?:number|cvc|cvv)|cvv|cvc|client[_-]?secret|ssn|social[_-]?security)/i';

    /** Redact a Monolog record before it reaches a log handler. */
    public function __invoke(LogRecord $record): LogRecord
    {
        return $record->with(
            message: $this->redactText($record->message),
            context: $this->redactValue($record->context),
            extra: $this->redactValue($record->extra),
        );
    }

    private function redactValue(mixed $value, ?string $key = null): mixed
    {
        if ($key !== null && preg_match(self::SENSITIVE_KEY, $key) === 1) {
            return self::REDACTED;
        }

        if (is_string($value)) {
            return $this->redactText($value);
        }

        if ($value instanceof Throwable) {
            return [
                'class' => $value::class,
                'message' => $this->redactText($value->getMessage()),
                'code' => $value->getCode(),
                'trace' => $this->redactText($value->getTraceAsString()),
            ];
        }

        if (is_array($value)) {
            $safe = [];

            foreach ($value as $nestedKey => $nestedValue) {
                $safe[$nestedKey] = $this->redactValue($nestedValue, (string) $nestedKey);
            }

            return $safe;
        }

        if ($value instanceof DateTimeInterface) {
            return $value->format(DateTimeInterface::ATOM);
        }

        if ($value instanceof Stringable) {
            return $this->redactText((string) $value);
        }

        if (is_object($value)) {
            // Avoid serializing models and arbitrary objects that may contain
            // credentials or personal data in properties.
            return ['class' => $value::class];
        }

        return $value;
    }

    private function redactText(string $value): string
    {
        // Keep untrusted multiline values from creating forged log entries.
        $value = preg_replace('/[\r\n]+/', ' ', $value) ?? $value;

        $value = preg_replace(
            '/([?&](?:access[_-]?token|refresh[_-]?token|token|api[_-]?key|client[_-]?secret|password|signature)=)[^&#\s]*/i',
            '$1'.self::REDACTED,
            $value,
        ) ?? $value;

        return preg_replace(
            '/(["\']?(?:password|passwd|secret|access[_-]?token|refresh[_-]?token|token|api[_-]?key|authorization|cookie|set-cookie|client[_-]?secret|card[_-]?(?:number|cvc|cvv)|cvv|cvc)["\']?\s*[:=]\s*)(?:Bearer\s+\S+|Basic\s+\S+|"[^"]*"|\'[^\']*\'|[^\s,;}\]]+)/i',
            '$1'.self::REDACTED,
            $value,
        ) ?? $value;
    }
}
