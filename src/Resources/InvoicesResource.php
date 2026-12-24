<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Invoices API resource (@generated). DO NOT EDIT. */
final class InvoicesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Retry a NAV submission for a invoice (POST /invoices/{id}/nav/retry)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function retryInvoiceNav(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/invoices/{id}/nav/retry', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Reconcile a invoice's NAV submission with NAV now (POST /invoices/{id}/nav/reconcile)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function reconcileInvoiceNav(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/invoices/{id}/nav/reconcile', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Resolve an uncertain NAV submission for a invoice (POST /invoices/{id}/nav/resolve)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function resolveInvoiceNav(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/invoices/{id}/nav/resolve', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Technically annul a invoice's NAV submission (POST /invoices/{id}/nav/annulment)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function annulInvoiceNav(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/invoices/{id}/nav/annulment', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * View shareable invoice (GET /invoices/shareable/{shareableId})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getShareableInvoice(string $shareableId, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/invoices/shareable/{shareableId}', ['path' => ['shareableId' => $shareableId], 'options' => $options]);
    }

    /**
     * Get shareable invoice as HTML (GET /invoices/shareable/{shareableId}/html)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function getShareableInvoiceHtml(string $shareableId, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('GET', '/invoices/shareable/{shareableId}/html', ['path' => ['shareableId' => $shareableId], 'query' => $query, 'expected' => 'text', 'options' => $options]);
    }

    /**
     * Download shareable invoice as PDF (GET /invoices/shareable/{shareableId}/pdf)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function getShareableInvoicePdf(string $shareableId, array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/invoices/shareable/{shareableId}/pdf', ['path' => ['shareableId' => $shareableId], 'query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Download shareable invoice as e-SLOG XML (GET /invoices/shareable/{shareableId}/eslog)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function getShareableInvoiceEslog(string $shareableId, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/invoices/shareable/{shareableId}/eslog', ['path' => ['shareableId' => $shareableId], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Return an unaccepted KSeF document to draft (POST /invoices/{id}/ksef/recover)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function recoverInvoiceFromKsef(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/invoices/{id}/ksef/recover', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get KSeF submission status (GET /invoices/{id}/ksef)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getInvoiceKsefState(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/invoices/{id}/ksef', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Submit or resume a KSeF invoice (POST /invoices/{id}/ksef/submit)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function submitInvoiceToKsef(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/invoices/{id}/ksef/submit', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Download verified KSeF UPO (GET /invoices/{id}/ksef/upo)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function getInvoiceKsefUpo(string $id, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/invoices/{id}/ksef/upo', ['path' => ['id' => $id], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * List all invoices (GET /invoices)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/invoices', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new invoice (POST /invoices)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/invoices', ['json' => $body, 'options' => $options]);
    }

    /**
     * Create invoice with pre-calculated totals (POST /invoices/custom)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function createCustom(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/invoices/custom', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get invoice by ID (GET /invoices/{id})
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/invoices/{id}', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Update an invoice (PATCH /invoices/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/invoices/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Get remaining invoice line quantities for a credit note (GET /invoices/{id}/credit-options)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getCreditOptions(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/invoices/{id}/credit-options', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Download invoice as XRechnung XML (GET /invoices/{id}/xrechnung)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function downloadInvoiceXRechnung(string $id, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/invoices/{id}/xrechnung', ['path' => ['id' => $id], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Download invoice as ZUGFeRD PDF (GET /invoices/{id}/zugferd)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function downloadInvoiceZugferd(string $id, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/invoices/{id}/zugferd', ['path' => ['id' => $id], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Get invoice version history (GET /invoices/{id}/versions)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getVersions(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/invoices/{id}/versions', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get specific invoice version (GET /invoices/{id}/versions/{version})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getVersion(string $id, int $version, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/invoices/{id}/versions/{version}', ['path' => ['id' => $id, 'version' => $version], 'options' => $options]);
    }

    /**
     * Render invoice preview (POST /invoices/render)
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function renderInvoicePreview(array $body, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('POST', '/invoices/render', ['query' => $query, 'json' => $body, 'expected' => 'text', 'options' => $options]);
    }

    /**
     * Void an invoice (POST /invoices/{id}/void)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function void(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/invoices/{id}/void', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Fiscalize an old invoice (deprecated) (POST /invoices/{id}/fiscalize)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function fiscalizeInvoice(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/invoices/{id}/fiscalize', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Change the buyer OIB of a fiscalized Croatian invoice (POST /invoices/{id}/change-buyer-oib)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function changeInvoiceBuyerOib(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/invoices/{id}/change-buyer-oib', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Render HTML (GET /documents/{id}/html)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function renderHtml(string $id, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('GET', '/documents/{id}/html', ['path' => ['id' => $id], 'query' => $query, 'expected' => 'text', 'options' => $options]);
    }

    /**
     * Render PDF (GET /documents/{id}/pdf)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function renderPdf(string $id, array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/documents/{id}/pdf', ['path' => ['id' => $id], 'query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

}
