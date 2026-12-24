<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Business Units API resource (@generated). DO NOT EDIT. */
final class BusinessUnitsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List business units (brands) (GET /business-units)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/business-units', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a business unit (brand) (POST /business-units)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/business-units', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get a business unit (brand) (GET /business-units/{id})
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/business-units/{id}', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Update a business unit (brand) (PATCH /business-units/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/business-units/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Archive a business unit (brand) (DELETE /business-units/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/business-units/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

}
