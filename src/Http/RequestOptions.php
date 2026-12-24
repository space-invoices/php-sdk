<?php

declare(strict_types=1);

namespace SpaceInvoices\Http;

final class RequestOptions
{
    /**
     * @param array<string, string> $extraHeaders
     */
    public function __construct(
        public readonly ?string $entityId = null,
        public readonly ?string $accountId = null,
        public readonly ?string $requestId = null,
        public readonly ?float $timeout = null,
        public readonly array $extraHeaders = [],
    ) {}

    /**
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public static function normalize(self|array|null $options): self
    {
        if ($options instanceof self) {
            return $options;
        }
        if ($options === null) {
            return new self();
        }
        $rawHeaders = $options['extra_headers'] ?? $options['extraHeaders'] ?? [];
        $headers = [];
        if (is_array($rawHeaders)) {
            foreach ($rawHeaders as $k => $v) {
                $headers[(string) $k] = (string) $v;
            }
        }
        $timeout = $options['timeout'] ?? null;
        return new self(
            entityId: isset($options['entity_id']) ? (string) $options['entity_id']
                : (isset($options['entityId']) ? (string) $options['entityId'] : null),
            accountId: isset($options['account_id']) ? (string) $options['account_id']
                : (isset($options['accountId']) ? (string) $options['accountId'] : null),
            requestId: isset($options['request_id']) ? (string) $options['request_id']
                : (isset($options['requestId']) ? (string) $options['requestId'] : null),
            timeout: is_numeric($timeout) ? (float) $timeout : null,
            extraHeaders: $headers,
        );
    }
}
