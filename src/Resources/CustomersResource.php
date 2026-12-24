<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Customers API resource (@generated). DO NOT EDIT. */
final class CustomersResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List all customers (GET /customers)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/customers', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new customer (POST /customers)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/customers', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get customer by ID (GET /customers/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/customers/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update a customer (PATCH /customers/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/customers/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete a customer (DELETE /customers/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/customers/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Get items sold to a customer (GET /customers/{id}/sold-items)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listCustomerSoldItems(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/customers/{id}/sold-items', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Restore a deleted customer (POST /customers/{id}/restore)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function restoreCustomer(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/customers/{id}/restore', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Permanently delete a customer (DELETE /customers/{id}/permanent)
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function permanentDeleteCustomer(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/customers/{id}/permanent', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

}
