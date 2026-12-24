<?php

declare(strict_types=1);

namespace SpaceInvoices\Http;

use InvalidArgumentException;

final class ClientConfig
{
    public const SDK_VERSION = '0.1.0';
    public const DEFAULT_BASE_URL = 'https://eu.spaceinvoices.com';
    public const DEFAULT_TIMEOUT_SECONDS = 125.0;
    public const DEFAULT_MAX_RETRIES = 2;
    public const DEFAULT_USER_AGENT = 'spaceinvoices-php/' . self::SDK_VERSION;
    public const CLIENT_HEADER_NAME = 'x-spaceinvoices-client';
    public const ENV_API_KEY = 'SPACEINVOICES_API_KEY';
    public const ENV_BASE_URL = 'SPACEINVOICES_BASE_URL';

    /** @var string|callable(): string */
    private readonly mixed $accessToken;
    public readonly string $baseUrl;
    public readonly int $maxRetries;

    /**
     * @param string|(callable(): string)|null $accessToken
     * @param (callable(int, array<string, string>, string): void)|null $onUnauthorized
     */
    public function __construct(
        string|callable|null $accessToken = null,
        ?string $baseUrl = null,
        public readonly ?string $entityId = null,
        public readonly ?string $accountId = null,
        public readonly ?string $clientName = null,
        public readonly float $timeout = self::DEFAULT_TIMEOUT_SECONDS,
        int $maxRetries = self::DEFAULT_MAX_RETRIES,
        public readonly mixed $onUnauthorized = null,
    ) {
        if ($accessToken === null) {
            $envToken = getenv(self::ENV_API_KEY);
            if (!is_string($envToken) || $envToken === '') {
                throw new InvalidArgumentException(
                    'accessToken is required (or set the ' . self::ENV_API_KEY . ' environment variable).'
                );
            }
            $this->accessToken = $envToken;
        } else {
            $this->accessToken = $accessToken;
        }

        $resolvedBase = $baseUrl;
        if ($resolvedBase === null || $resolvedBase === '') {
            $envBase = getenv(self::ENV_BASE_URL);
            $resolvedBase = (is_string($envBase) && $envBase !== '') ? $envBase : self::DEFAULT_BASE_URL;
        }
        $this->baseUrl = rtrim($resolvedBase, '/');
        $this->maxRetries = max(0, $maxRetries);
    }

    public function resolveToken(): string
    {
        if (is_callable($this->accessToken)) {
            return (string) ($this->accessToken)();
        }
        return $this->accessToken;
    }
}
