<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Price Lists API resource (@generated). DO NOT EDIT. */
final class PriceListsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Resolve effective item prices (GET /items/prices)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function resolveItemPrices(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/items/prices', ['query' => $query, 'options' => $options]);
    }

    /**
     * List price lists (GET /price-lists)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/price-lists', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a price list (POST /price-lists)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/price-lists', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get a price list (GET /price-lists/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/price-lists/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update a price list (PATCH /price-lists/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/price-lists/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete a price list (DELETE /price-lists/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/price-lists/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * List the prices of a price list (GET /price-lists/{id}/prices)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listPriceListPrices(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/price-lists/{id}/prices', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Set prices in a price list (POST /price-lists/{id}/prices)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function upsertPriceListPrices(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/price-lists/{id}/prices', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Set prices in bulk (POST /price-lists/{id}/prices/bulk)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function bulkSetPriceListPrices(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/price-lists/{id}/prices/bulk', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Remove an item's price from a price list (DELETE /price-lists/{id}/prices/{item_id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function removePriceListPrice(string $id, string $itemId, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/price-lists/{id}/prices/{item_id}', ['path' => ['id' => $id, 'item_id' => $itemId], 'expected' => 'void', 'options' => $options]);
    }

}
