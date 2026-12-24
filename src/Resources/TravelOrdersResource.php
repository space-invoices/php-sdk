<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Travel Orders API resource (@generated). DO NOT EDIT. */
final class TravelOrdersResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List travel orders (GET /travel-orders)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/travel-orders', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a travel order (POST /travel-orders)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/travel-orders', ['json' => $body, 'options' => $options]);
    }

    /**
     * Preview a travel order calculation (POST /travel-orders/preview)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function preview(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/travel-orders/preview', ['json' => $body, 'options' => $options]);
    }

    /**
     * Render a travel order preview (POST /travel-orders/render)
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function renderTravelOrderPreview(array $body, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('POST', '/travel-orders/render', ['query' => $query, 'json' => $body, 'expected' => 'text', 'options' => $options]);
    }

    /**
     * Calculate a travel order route distance (POST /travel-orders/route-distance)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function calculateTravelOrderRouteDistance(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/travel-orders/route-distance', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get a travel order (GET /travel-orders/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/travel-orders/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update a travel order (PATCH /travel-orders/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/travel-orders/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete a draft travel order (DELETE /travel-orders/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/travel-orders/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Approve a travel order (POST /travel-orders/{id}/approve)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function approveTravelOrder(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/travel-orders/{id}/approve', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Settle a travel order (POST /travel-orders/{id}/settle)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function settleTravelOrder(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/travel-orders/{id}/settle', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Reopen a settled travel order (POST /travel-orders/{id}/reopen)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function reopenTravelOrder(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/travel-orders/{id}/reopen', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Cancel a travel order (POST /travel-orders/{id}/cancel)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function cancelTravelOrder(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/travel-orders/{id}/cancel', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Download a travel order PDF (GET /travel-orders/{id}/pdf)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function renderPdf(string $id, array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/travel-orders/{id}/pdf', ['path' => ['id' => $id], 'query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Render a travel order as HTML (GET /travel-orders/{id}/html)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function renderHtml(string $id, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('GET', '/travel-orders/{id}/html', ['path' => ['id' => $id], 'query' => $query, 'expected' => 'text', 'options' => $options]);
    }

}
