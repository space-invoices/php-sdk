<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Shipping Connections API resource (@generated). DO NOT EDIT. */
final class ShippingConnectionsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List shipping connections (GET /shipping-connections)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listShippingConnections(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/shipping-connections', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a shipping connection (POST /shipping-connections)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/shipping-connections', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get a shipping connection (GET /shipping-connections/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getShippingConnection(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/shipping-connections/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update a shipping connection (PATCH /shipping-connections/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/shipping-connections/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete a shipping connection (DELETE /shipping-connections/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/shipping-connections/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

}
