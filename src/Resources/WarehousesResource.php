<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Warehouses API resource (@generated). DO NOT EDIT. */
final class WarehousesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List warehouses (GET /warehouses)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/warehouses', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a warehouse (POST /warehouses)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/warehouses', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get a warehouse (GET /warehouses/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/warehouses/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update a warehouse (PATCH /warehouses/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/warehouses/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete a warehouse (DELETE /warehouses/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/warehouses/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

}
