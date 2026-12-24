<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Taxes API resource (@generated). DO NOT EDIT. */
final class TaxesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List all taxes (GET /taxes)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/taxes', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new tax (POST /taxes)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/taxes', ['json' => $body, 'options' => $options]);
    }

    /**
     * Replace tax rates (PUT /taxes/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function replaceTax(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/taxes/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Add new tax rate(s) (PATCH /taxes/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/taxes/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete a tax (DELETE /taxes/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/taxes/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Restore a deleted tax (POST /taxes/{id}/restore)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function restoreTax(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/taxes/{id}/restore', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Permanently delete a tax (DELETE /taxes/{id}/permanent)
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function permanentDeleteTax(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/taxes/{id}/permanent', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

}
