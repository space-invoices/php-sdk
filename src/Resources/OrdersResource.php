<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Orders API resource (@generated). DO NOT EDIT. */
final class OrdersResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List all orders (GET /orders)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/orders', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new order (POST /orders)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/orders', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get order by ID (GET /orders/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/orders/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update an order (PATCH /orders/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/orders/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete an order (DELETE /orders/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/orders/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Process or retry an order (POST /orders/{id}/process)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function processOrder(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/orders/{id}/process', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Cancel an order (POST /orders/{id}/cancel)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function cancelOrder(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/orders/{id}/cancel', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Reissue an order invoice (POST /orders/{id}/reissue)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function reissueOrder(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/orders/{id}/reissue', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Start order packing-list PDF export (POST /orders/export/pdf)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function startOrdersPdfExport(?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/orders/export/pdf', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get order packing-list PDF export job status (GET /orders/export/pdf/{jobId})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getOrdersPdfExportJob(string $jobId, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/orders/export/pdf/{jobId}', ['path' => ['jobId' => $jobId], 'options' => $options]);
    }

    /**
     * Download completed order packing-list PDF export (GET /orders/export/pdf/{jobId}/download)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function downloadOrdersPdfExport(string $jobId, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/orders/export/pdf/{jobId}/download', ['path' => ['jobId' => $jobId], 'expected' => 'binary', 'options' => $options]);
    }

}
