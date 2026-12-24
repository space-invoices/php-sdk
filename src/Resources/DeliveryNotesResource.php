<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Delivery Notes API resource (@generated). DO NOT EDIT. */
final class DeliveryNotesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * View shareable delivery note (GET /delivery-notes/shareable/{shareableId})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getShareableDeliveryNote(string $shareableId, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/delivery-notes/shareable/{shareableId}', ['path' => ['shareableId' => $shareableId], 'options' => $options]);
    }

    /**
     * Get shareable delivery note as HTML (GET /delivery-notes/shareable/{shareableId}/html)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function getShareableDeliveryNoteHtml(string $shareableId, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('GET', '/delivery-notes/shareable/{shareableId}/html', ['path' => ['shareableId' => $shareableId], 'query' => $query, 'expected' => 'text', 'options' => $options]);
    }

    /**
     * Download shareable delivery note as PDF (GET /delivery-notes/shareable/{shareableId}/pdf)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function getShareableDeliveryNotePdf(string $shareableId, array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/delivery-notes/shareable/{shareableId}/pdf', ['path' => ['shareableId' => $shareableId], 'query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * List all delivery notes (GET /delivery-notes)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/delivery-notes', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new delivery note (POST /delivery-notes)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/delivery-notes', ['json' => $body, 'options' => $options]);
    }

    /**
     * Create delivery note with pre-calculated totals (POST /delivery-notes/custom)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function createCustom(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/delivery-notes/custom', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get delivery note by ID (GET /delivery-notes/{id})
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/delivery-notes/{id}', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Update a delivery note (PATCH /delivery-notes/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/delivery-notes/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Get delivery note version history (GET /delivery-notes/{id}/versions)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getVersions(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/delivery-notes/{id}/versions', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get specific delivery note version (GET /delivery-notes/{id}/versions/{version})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getVersion(string $id, int $version, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/delivery-notes/{id}/versions/{version}', ['path' => ['id' => $id, 'version' => $version], 'options' => $options]);
    }

    /**
     * Render delivery note preview (POST /delivery-notes/render)
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function renderDeliveryNotePreview(array $body, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('POST', '/delivery-notes/render', ['query' => $query, 'json' => $body, 'expected' => 'text', 'options' => $options]);
    }

    /**
     * Void a delivery note (POST /delivery-notes/{id}/void)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function void(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/delivery-notes/{id}/void', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Sign a delivery note (POST /delivery-notes/{id}/sign)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function signDeliveryNote(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/delivery-notes/{id}/sign', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Update delivery note quantities (PATCH /delivery-notes/{id}/quantities)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function setDeliveryNoteQuantities(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/delivery-notes/{id}/quantities', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

}
