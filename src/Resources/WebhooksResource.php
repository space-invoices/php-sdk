<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Webhooks API resource (@generated). DO NOT EDIT. */
final class WebhooksResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List all webhooks (GET /webhooks)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/webhooks', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new webhook (POST /webhooks)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/webhooks', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get a webhook by ID (GET /webhooks/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/webhooks/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update a webhook (PATCH /webhooks/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/webhooks/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete a webhook (DELETE /webhooks/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function delete(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('DELETE', '/webhooks/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Test a webhook (POST /webhooks/{id}/test)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function testWebhook(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/webhooks/{id}/test', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * List webhook deliveries (GET /webhooks/{id}/deliveries)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getWebhookDeliveries(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/webhooks/{id}/deliveries', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Rotate webhook secret (POST /webhooks/{id}/rotate-secret)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function rotateWebhookSecret(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/webhooks/{id}/rotate-secret', ['path' => ['id' => $id], 'options' => $options]);
    }

}
