<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Exports API resource (@generated). DO NOT EDIT. */
final class ExportsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Export documents to Excel or CSV (GET /documents/export)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportDocuments(array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/documents/export', ['query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Export sales per item for a period (GET /documents/export/sales-per-item)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportSalesPerItem(array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/documents/export/sales-per-item', ['query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Export inventory on a date (GET /documents/export/inventory)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportInventory(array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/documents/export/inventory', ['query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Export accrued revenue by category for a period (GET /documents/export/revenue-by-category)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportRevenueByCategory(array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/documents/export/revenue-by-category', ['query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Start bulk PDF export (POST /documents/export/pdf)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function startPdfExport(?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/documents/export/pdf', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get PDF export job status (GET /documents/export/pdf/{jobId})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getPdfStatus(string $jobId, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/documents/export/pdf/{jobId}', ['path' => ['jobId' => $jobId], 'options' => $options]);
    }

    /**
     * Download completed PDF export archive (GET /documents/export/pdf/{jobId}/download)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function downloadPdfExport(string $jobId, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/documents/export/pdf/{jobId}/download', ['path' => ['jobId' => $jobId], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Start an e-invoice ZIP export (POST /documents/export/e-invoice)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function startEInvoiceExport(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/documents/export/e-invoice', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get e-invoice ZIP export status (GET /documents/export/e-invoice/{jobId})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function pollEInvoiceExport(string $jobId, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/documents/export/e-invoice/{jobId}', ['path' => ['jobId' => $jobId], 'options' => $options]);
    }

    /**
     * Download a completed e-invoice ZIP (GET /documents/export/e-invoice/{jobId}/download)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function downloadEInvoiceExport(string $jobId, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/documents/export/e-invoice/{jobId}/download', ['path' => ['jobId' => $jobId], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Start bulk e-SLOG export (POST /documents/export/eslog)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function startEslogExport(?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/documents/export/eslog', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get e-SLOG export job status (GET /documents/export/eslog/{jobId})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getEslogStatus(string $jobId, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/documents/export/eslog/{jobId}', ['path' => ['jobId' => $jobId], 'options' => $options]);
    }

    /**
     * Download completed e-SLOG export archive (GET /documents/export/eslog/{jobId}/download)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function downloadEslogExport(string $jobId, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/documents/export/eslog/{jobId}/download', ['path' => ['jobId' => $jobId], 'expected' => 'binary', 'options' => $options]);
    }

}
