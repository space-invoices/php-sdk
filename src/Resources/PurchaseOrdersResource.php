<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Purchase Orders API resource (@generated). DO NOT EDIT. */
final class PurchaseOrdersResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * View shareable purchase order (GET /purchase-orders/shareable/{shareableId})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getShareablePurchaseOrder(string $shareableId, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/purchase-orders/shareable/{shareableId}', ['path' => ['shareableId' => $shareableId], 'options' => $options]);
    }

    /**
     * Get shareable purchase order as HTML (GET /purchase-orders/shareable/{shareableId}/html)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function getShareablePurchaseOrderHtml(string $shareableId, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('GET', '/purchase-orders/shareable/{shareableId}/html', ['path' => ['shareableId' => $shareableId], 'query' => $query, 'expected' => 'text', 'options' => $options]);
    }

    /**
     * Download shareable purchase order as PDF (GET /purchase-orders/shareable/{shareableId}/pdf)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function getShareablePurchaseOrderPdf(string $shareableId, array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/purchase-orders/shareable/{shareableId}/pdf', ['path' => ['shareableId' => $shareableId], 'query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * List all purchase orders (GET /purchase-orders)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/purchase-orders', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new purchase order (POST /purchase-orders)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/purchase-orders', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get purchase order by ID (GET /purchase-orders/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/purchase-orders/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update a purchase order (PATCH /purchase-orders/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/purchase-orders/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Get purchase order version history (GET /purchase-orders/{id}/versions)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getVersions(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/purchase-orders/{id}/versions', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get specific purchase order version (GET /purchase-orders/{id}/versions/{version})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getVersion(string $id, int $version, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/purchase-orders/{id}/versions/{version}', ['path' => ['id' => $id, 'version' => $version], 'options' => $options]);
    }

    /**
     * Render purchase order preview (POST /purchase-orders/render)
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function renderPurchaseOrderPreview(array $body, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('POST', '/purchase-orders/render', ['query' => $query, 'json' => $body, 'expected' => 'text', 'options' => $options]);
    }

    /**
     * Void a purchase order (POST /purchase-orders/{id}/void)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function void(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/purchase-orders/{id}/void', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

}
