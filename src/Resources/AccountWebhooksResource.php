<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Account Webhooks API resource (@generated). DO NOT EDIT. */
final class AccountWebhooksResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List all account webhooks (GET /account-webhooks)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/account-webhooks', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new account webhook (POST /account-webhooks)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/account-webhooks', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get an account webhook by ID (GET /account-webhooks/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/account-webhooks/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update an account webhook (PATCH /account-webhooks/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/account-webhooks/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete an account webhook (DELETE /account-webhooks/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function delete(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('DELETE', '/account-webhooks/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Test an account webhook (POST /account-webhooks/{id}/test)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function testAccountWebhook(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/account-webhooks/{id}/test', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * List account webhook deliveries (GET /account-webhooks/{id}/deliveries)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getAccountWebhookDeliveries(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/account-webhooks/{id}/deliveries', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Rotate account webhook secret (POST /account-webhooks/{id}/rotate-secret)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function rotateAccountWebhookSecret(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/account-webhooks/{id}/rotate-secret', ['path' => ['id' => $id], 'options' => $options]);
    }

}
