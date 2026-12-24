<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Shipments API resource (@generated). DO NOT EDIT. */
final class ShipmentsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get an order's shipment draft (GET /orders/{id}/shipment-draft)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getOrderShipmentDraft(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/orders/{id}/shipment-draft', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * List shipments (GET /shipments)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listShipments(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/shipments', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a shipment (POST /shipments)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/shipments', ['json' => $body, 'options' => $options]);
    }

    /**
     * Download several labels as one PDF (POST /shipments/labels)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function downloadShipmentLabels(array $body, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('POST', '/shipments/labels', ['json' => $body, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Get a shipment (GET /shipments/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getShipment(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/shipments/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Download a shipment label (GET /shipments/{id}/label)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function downloadShipmentLabel(string $id, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/shipments/{id}/label', ['path' => ['id' => $id], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Cancel a shipment (POST /shipments/{id}/cancel)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function cancelShipment(string $id, ?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/shipments/{id}/cancel', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

}
