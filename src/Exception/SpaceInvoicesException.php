<?php

declare(strict_types=1);

namespace SpaceInvoices\Exception;

use RuntimeException;
use Throwable;

class SpaceInvoicesException extends RuntimeException
{
    /**
     * @param array<string, string> $headers
     */
    public function __construct(
        public readonly int $status,
        public readonly mixed $body = null,
        public readonly ?string $errorCode = null,
        string $message = '',
        public readonly mixed $cause = null,
        public readonly array $headers = [],
        ?Throwable $previous = null,
    ) {
        parent::__construct($message !== '' ? $message : "API error {$status}", $status, $previous);
    }

    /**
     * @param array<string, string> $headers
     */
    public static function fromResponse(int $status, array $headers, string $rawBody): self
    {
        $body = $rawBody !== '' ? (json_decode($rawBody, true) ?? $rawBody) : null;
        $code = is_array($body) && isset($body['code']) && is_string($body['code']) ? $body['code'] : null;
        $message = is_array($body) && isset($body['message']) && is_string($body['message'])
            ? $body['message']
            : (is_array($body) && isset($body['error']) && is_string($body['error']) ? $body['error'] : "API error {$status}");
        $cause = is_array($body) ? ($body['cause'] ?? $body['errors'] ?? null) : null;

        return match (true) {
            $status === 400 => new BadRequestException($status, $body, $code, $message, $cause, $headers),
            $status === 401 => new AuthenticationException($status, $body, $code, $message, $cause, $headers),
            $status === 402 => new PaymentRequiredException($status, $body, $code, $message, $cause, $headers),
            $status === 403 => new ForbiddenException($status, $body, $code, $message, $cause, $headers),
            $status === 404 => new NotFoundException($status, $body, $code, $message, $cause, $headers),
            $status === 409 => new ConflictException($status, $body, $code, $message, $cause, $headers),
            $status === 413 => new PayloadTooLargeException($status, $body, $code, $message, $cause, $headers),
            $status === 422 => new ValidationException($status, $body, $code, $message, $cause, $headers),
            $status === 429 => new RateLimitException($status, $body, $code, $message, $cause, $headers),
            $status >= 500 => new ServerException($status, $body, $code, $message, $cause, $headers),
            default => new self($status, $body, $code, $message, $cause, $headers),
        };
    }
}
