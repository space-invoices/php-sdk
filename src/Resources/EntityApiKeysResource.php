<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Entity API Keys API resource (@generated). DO NOT EDIT. */
final class EntityApiKeysResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List entity API keys (GET /entities/api-keys)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listEntityApiKeys(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/entities/api-keys', ['options' => $options]);
    }

    /**
     * Create entity API key (POST /entities/api-keys)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/entities/api-keys', ['json' => $body, 'options' => $options]);
    }

    /**
     * Delete entity API key (DELETE /entities/api-keys/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function delete(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('DELETE', '/entities/api-keys/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Revoke all integration keys (POST /entities/api-keys/revoke-integration)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function revokeEntityApiKeyIntegration(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/entities/api-keys/revoke-integration', ['options' => $options]);
    }

}
