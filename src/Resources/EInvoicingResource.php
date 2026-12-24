<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated E-Invoicing API resource (@generated). DO NOT EDIT. */
final class EInvoicingResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get Croatian FINA e-Račun settings (GET /e-invoicing/fina-eracun/settings)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getFinaEracunSettings(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/e-invoicing/fina-eracun/settings', ['options' => $options]);
    }

    /**
     * Update Croatian FINA e-Račun settings (PATCH /e-invoicing/fina-eracun/settings)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateFinaEracunSettings(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/e-invoicing/fina-eracun/settings', ['json' => $body, 'options' => $options]);
    }

    /**
     * Verify the FINA e-Račun connection (POST /e-invoicing/fina-eracun/enrollment/verify)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function verifyFinaEracunEnrollment(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/fina-eracun/enrollment/verify', ['options' => $options]);
    }

    /**
     * Download the prefilled FINA power of attorney form (GET /e-invoicing/fina-eracun/enrollment/authorization-form)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function getFinaEracunAuthorizationForm(array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/e-invoicing/fina-eracun/enrollment/authorization-form', ['query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Get e-invoicing settings (GET /e-invoicing/settings)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/e-invoicing/settings', ['options' => $options]);
    }

    /**
     * Update e-invoicing settings (PATCH /e-invoicing/settings)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/e-invoicing/settings', ['json' => $body, 'options' => $options]);
    }

    /**
     * Sync enrollment (POST /e-invoicing/enrollment/sync)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function syncEInvoicingEnrollment(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/enrollment/sync', ['options' => $options]);
    }

    /**
     * Create verification link (POST /e-invoicing/enrollment/verification-link)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/enrollment/verification-link', ['options' => $options]);
    }

    /**
     * Start French e-invoicing enrollment (POST /e-invoicing/enrollment/authorize)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function createEInvoicingEnrollmentAuthorization(?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/enrollment/authorize', ['json' => $body, 'options' => $options]);
    }

    /**
     * Disconnect French e-invoicing (POST /e-invoicing/enrollment/disconnect)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function disconnectEInvoicingEnrollment(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/enrollment/disconnect', ['options' => $options]);
    }

    /**
     * Look up a French e-invoicing recipient (POST /e-invoicing/france/directory/lookup)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function lookupFranceEInvoicingDirectory(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/france/directory/lookup', ['json' => $body, 'options' => $options]);
    }

    /**
     * List received e-invoices (GET /e-invoicing/received-documents)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listReceivedEInvoices(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/e-invoicing/received-documents', ['query' => $query, 'options' => $options]);
    }

    /**
     * Download a received e-invoice (GET /e-invoicing/received-documents/{id}/download)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function downloadReceivedEInvoice(string $id, array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/e-invoicing/received-documents/{id}/download', ['path' => ['id' => $id], 'query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Accept a received e-invoice as an expense (POST /e-invoicing/received-documents/{id}/accept)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function acceptReceivedEInvoice(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/received-documents/{id}/accept', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Send a received invoice lifecycle action (POST /e-invoicing/received-documents/{id}/lifecycle)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function sendReceivedEInvoiceLifecycle(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/received-documents/{id}/lifecycle', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * List French e-reporting records (GET /e-invoicing/reporting-records)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listFrenchEReportingRecords(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/e-invoicing/reporting-records', ['query' => $query, 'options' => $options]);
    }

    /**
     * Retry a failed French e-reporting record (POST /e-invoicing/reporting-records/{id}/retry)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function retryFrenchEReportingRecord(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/reporting-records/{id}/retry', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get supplier status (deprecated) (GET /e-invoicing/supplier)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getEInvoicingSupplier(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/e-invoicing/supplier', ['options' => $options]);
    }

    /**
     * Register supplier (deprecated) (POST /e-invoicing/supplier)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function registerEInvoicingSupplier(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/supplier', ['json' => $body, 'options' => $options]);
    }

    /**
     * Update supplier (deprecated) (PATCH /e-invoicing/supplier)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateEInvoicingSupplier(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/e-invoicing/supplier', ['json' => $body, 'options' => $options]);
    }

    /**
     * Check Peppol recipient (POST /e-invoicing/recipients/check)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function checkEInvoicingRecipient(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/recipients/check', ['json' => $body, 'options' => $options]);
    }

    /**
     * Check German e-invoicing readiness (POST /e-invoicing/german/validate)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function checkGermanEInvoicingReadiness(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/german/validate', ['options' => $options]);
    }

    /**
     * Search Peppol customer (deprecated) (POST /e-invoicing/customer-search)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function searchEInvoicingCustomer(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/customer-search', ['json' => $body, 'options' => $options]);
    }

    /**
     * Send document (POST /e-invoicing/documents/{id}/send)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function sendEInvoicingDocument(string $id, ?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/documents/{id}/send', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Send e-invoice (deprecated) (POST /e-invoicing/send/{documentType}/{documentId})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function sendEInvoice(string|int $documentType, string $documentId, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/send/{documentType}/{documentId}', ['path' => ['documentType' => $documentType, 'documentId' => $documentId], 'json' => $body, 'options' => $options]);
    }

    /**
     * Download Italian invoice or credit note XML (GET /e-invoicing/documents/{id}/fatturapa)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function downloadFatturaPaXml(string $id, array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/e-invoicing/documents/{id}/fatturapa', ['path' => ['id' => $id], 'query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * List submissions (GET /e-invoicing/submissions)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listEInvoicingSubmissions(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/e-invoicing/submissions', ['query' => $query, 'options' => $options]);
    }

    /**
     * Get submission detail (GET /e-invoicing/submissions/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/e-invoicing/submissions/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Retry failed submission (POST /e-invoicing/submissions/{id}/retry)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function retryEInvoicingSubmissionById(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/e-invoicing/submissions/{id}/retry', ['path' => ['id' => $id], 'options' => $options]);
    }

}
