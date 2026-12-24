<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Financial Categories API resource (@generated). DO NOT EDIT. */
final class FinancialCategoriesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List financial categories (GET /financial-categories)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/financial-categories', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a financial category (POST /financial-categories)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/financial-categories', ['json' => $body, 'options' => $options]);
    }

    /**
     * Update a financial category (PATCH /financial-categories/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/financial-categories/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Archive a financial category (DELETE /financial-categories/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/financial-categories/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Get accrued revenue grouped by financial category (GET /financial-categories/revenue-summary)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getRevenueByFinancialCategory(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/financial-categories/revenue-summary', ['query' => $query, 'options' => $options]);
    }

    /**
     * Atomically update saved categories for multiple document line items (PATCH /financial-categories/document-items/batch)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateDocumentItemFinancialCategories(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/financial-categories/document-items/batch', ['json' => $body, 'options' => $options]);
    }

    /**
     * Update the saved category for a document line item (PATCH /financial-categories/document-items/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateDocumentItemFinancialCategory(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/financial-categories/document-items/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

}
