<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Advance Invoices API resource (@generated). DO NOT EDIT. */
final class AdvanceInvoicesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Retry a NAV submission for a advance invoice (POST /advance-invoices/{id}/nav/retry)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function retryAdvanceInvoiceNav(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/advance-invoices/{id}/nav/retry', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Reconcile a advance invoice's NAV submission with NAV now (POST /advance-invoices/{id}/nav/reconcile)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function reconcileAdvanceInvoiceNav(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/advance-invoices/{id}/nav/reconcile', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Resolve an uncertain NAV submission for a advance invoice (POST /advance-invoices/{id}/nav/resolve)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function resolveAdvanceInvoiceNav(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/advance-invoices/{id}/nav/resolve', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Technically annul a advance invoice's NAV submission (POST /advance-invoices/{id}/nav/annulment)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function annulAdvanceInvoiceNav(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/advance-invoices/{id}/nav/annulment', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * View shareable advance invoice (GET /advance-invoices/shareable/{shareableId})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getShareableAdvanceInvoice(string $shareableId, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/advance-invoices/shareable/{shareableId}', ['path' => ['shareableId' => $shareableId], 'options' => $options]);
    }

    /**
     * Get shareable advance invoice as HTML (GET /advance-invoices/shareable/{shareableId}/html)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function getShareableAdvanceInvoiceHtml(string $shareableId, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('GET', '/advance-invoices/shareable/{shareableId}/html', ['path' => ['shareableId' => $shareableId], 'query' => $query, 'expected' => 'text', 'options' => $options]);
    }

    /**
     * Download shareable advance invoice as PDF (GET /advance-invoices/shareable/{shareableId}/pdf)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function getShareableAdvanceInvoicePdf(string $shareableId, array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/advance-invoices/shareable/{shareableId}/pdf', ['path' => ['shareableId' => $shareableId], 'query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Download shareable advance invoice as e-SLOG XML (GET /advance-invoices/shareable/{shareableId}/eslog)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function getShareableAdvanceInvoiceEslog(string $shareableId, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/advance-invoices/shareable/{shareableId}/eslog', ['path' => ['shareableId' => $shareableId], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * List all advance invoices (GET /advance-invoices)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/advance-invoices', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new advance invoice (POST /advance-invoices)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/advance-invoices', ['json' => $body, 'options' => $options]);
    }

    /**
     * Create advance invoice with pre-calculated totals (POST /advance-invoices/custom)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function createCustom(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/advance-invoices/custom', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get advance invoice by ID (GET /advance-invoices/{id})
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/advance-invoices/{id}', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Update an advance invoice (PATCH /advance-invoices/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/advance-invoices/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Get advance invoice version history (GET /advance-invoices/{id}/versions)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getVersions(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/advance-invoices/{id}/versions', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get specific advance invoice version (GET /advance-invoices/{id}/versions/{version})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getVersion(string $id, int $version, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/advance-invoices/{id}/versions/{version}', ['path' => ['id' => $id, 'version' => $version], 'options' => $options]);
    }

    /**
     * Render advance invoice preview (POST /advance-invoices/render)
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function renderAdvanceInvoicePreview(array $body, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('POST', '/advance-invoices/render', ['query' => $query, 'json' => $body, 'expected' => 'text', 'options' => $options]);
    }

    /**
     * Void an advance invoice (POST /advance-invoices/{id}/void)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function void(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/advance-invoices/{id}/void', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

}
