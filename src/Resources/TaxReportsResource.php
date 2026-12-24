<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Tax Reports API resource (@generated). DO NOT EDIT. */
final class TaxReportsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get tax liability estimate (GET /tax-reports/liability)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getTaxLiabilityReport(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/tax-reports/liability', ['query' => $query, 'options' => $options]);
    }

    /**
     * List tax authority payments (GET /tax-reports/payments)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/tax-reports/payments', ['query' => $query, 'options' => $options]);
    }

    /**
     * Record a tax authority payment (POST /tax-reports/payments)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/tax-reports/payments', ['json' => $body, 'options' => $options]);
    }

    /**
     * Update a tax authority payment (PATCH /tax-reports/payments/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/tax-reports/payments/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete a tax authority payment (DELETE /tax-reports/payments/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/tax-reports/payments/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Get EU OSS sales tracking (GET /tax-reports/eu/oss)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getEuOssReport(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/tax-reports/eu/oss', ['query' => $query, 'options' => $options]);
    }

    /**
     * Generate combined KIR/KPR VAT ledgers (POST /tax-reports/kir)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function generateKirExport(array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('POST', '/tax-reports/kir', ['query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Get Slovenia yearly tax profile (GET /tax-reports/si/profile)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getSloveniaTaxProfile(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/tax-reports/si/profile', ['options' => $options]);
    }

    /**
     * Update Slovenia yearly tax profile (PUT /tax-reports/si/profile)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateSloveniaTaxProfile(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/tax-reports/si/profile', ['json' => $body, 'options' => $options]);
    }

    /**
     * Review yearly Slovenia normirani filing (POST /tax-reports/si/yearly/normirani/review)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function reviewSloveniaYearlyNormiraniReport(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/tax-reports/si/yearly/normirani/review', ['json' => $body, 'options' => $options]);
    }

    /**
     * Export yearly Slovenia normirani XML (POST /tax-reports/si/yearly/normirani/export)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportSloveniaYearlyNormiraniReport(array $body, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('POST', '/tax-reports/si/yearly/normirani/export', ['json' => $body, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Export Slovenia VOD XML ZIP (POST /tax-reports/si/accounting/vod/export)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportSloveniaVodXml(array $body, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('POST', '/tax-reports/si/accounting/vod/export', ['json' => $body, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Export Slovenia miniMAX accounting XML (POST /tax-reports/si/accounting/minimax/export)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportSloveniaMinimaxXml(array $body, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('POST', '/tax-reports/si/accounting/minimax/export', ['json' => $body, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Export Slovenia VASCO accounting XML (POST /tax-reports/si/accounting/vasco/export)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportSloveniaVascoXml(array $body, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('POST', '/tax-reports/si/accounting/vasco/export', ['json' => $body, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Export QuickBooks Online import files (GET /tax-reports/accounting/quickbooks/export)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportQuickbooksCsv(array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/tax-reports/accounting/quickbooks/export', ['query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Export Germany DATEV booking batch (Buchungsstapel) (POST /tax-reports/de/accounting/datev/export)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportGermanyDatevCsv(array $body, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('POST', '/tax-reports/de/accounting/datev/export', ['json' => $body, 'expected' => 'binary', 'options' => $options]);
    }

}
