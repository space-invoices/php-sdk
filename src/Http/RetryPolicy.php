<?php

declare(strict_types=1);

namespace SpaceInvoices\Http;

final class RetryPolicy
{
    public const INITIAL_BACKOFF_SECONDS = 0.5;
    public const MAX_BACKOFF_SECONDS = 8.0;

    /** @var array<int, true> */
    private const RETRYABLE_STATUSES = [429 => true, 500 => true, 502 => true, 503 => true, 504 => true];

    /** @var array<string, true> */
    private const IDEMPOTENT_METHODS = ['GET' => true, 'HEAD' => true, 'OPTIONS' => true, 'PUT' => true, 'DELETE' => true];

    public static function canRetry(string $method, ?string $requestId): bool
    {
        if (isset(self::IDEMPOTENT_METHODS[strtoupper($method)])) {
            return true;
        }
        return $requestId !== null && trim($requestId) !== '';
    }

    public static function isRetryableStatus(int $status): bool
    {
        return isset(self::RETRYABLE_STATUSES[$status]);
    }

    public static function parseRetryAfter(?string $header): ?float
    {
        if ($header === null || trim($header) === '') {
            return null;
        }
        $trimmed = trim($header);
        if (is_numeric($trimmed)) {
            return max(0.0, min((float) $trimmed, self::MAX_BACKOFF_SECONDS));
        }
        $timestamp = strtotime($trimmed);
        if ($timestamp !== false) {
            return max(0.0, min((float) ($timestamp - time()), self::MAX_BACKOFF_SECONDS));
        }
        return null;
    }

    public static function computeBackoffSeconds(int $attempt, ?float $retryAfter = null): float
    {
        if ($retryAfter !== null) {
            return $retryAfter;
        }
        $base = min(self::INITIAL_BACKOFF_SECONDS * (2 ** $attempt), self::MAX_BACKOFF_SECONDS);
        $jitter = 0.75 + (random_int(0, 250) / 1000.0);
        return $base * $jitter;
    }
}
