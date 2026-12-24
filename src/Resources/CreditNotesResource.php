<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated CreditNotes API resource (@generated). DO NOT EDIT. */
final class CreditNotesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Retry a NAV submission for a credit note (POST /credit-notes/{id}/nav/retry)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function retryCreditNoteNav(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/credit-notes/{id}/nav/retry', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Reconcile a credit note's NAV submission with NAV now (POST /credit-notes/{id}/nav/reconcile)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function reconcileCreditNoteNav(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/credit-notes/{id}/nav/reconcile', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Resolve an uncertain NAV submission for a credit note (POST /credit-notes/{id}/nav/resolve)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function resolveCreditNoteNav(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/credit-notes/{id}/nav/resolve', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Technically annul a credit note's NAV submission (POST /credit-notes/{id}/nav/annulment)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function annulCreditNoteNav(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/credit-notes/{id}/nav/annulment', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * View shareable credit note (GET /credit-notes/shareable/{shareableId})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getShareableCreditNote(string $shareableId, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/credit-notes/shareable/{shareableId}', ['path' => ['shareableId' => $shareableId], 'options' => $options]);
    }

    /**
     * Get shareable credit note as HTML (GET /credit-notes/shareable/{shareableId}/html)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function getShareableCreditNoteHtml(string $shareableId, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('GET', '/credit-notes/shareable/{shareableId}/html', ['path' => ['shareableId' => $shareableId], 'query' => $query, 'expected' => 'text', 'options' => $options]);
    }

    /**
     * Download shareable credit note as PDF (GET /credit-notes/shareable/{shareableId}/pdf)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function getShareableCreditNotePdf(string $shareableId, array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/credit-notes/shareable/{shareableId}/pdf', ['path' => ['shareableId' => $shareableId], 'query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Download shareable credit note as e-SLOG XML (GET /credit-notes/shareable/{shareableId}/eslog)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function getShareableCreditNoteEslog(string $shareableId, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/credit-notes/shareable/{shareableId}/eslog', ['path' => ['shareableId' => $shareableId], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Return an unaccepted KSeF document to draft (POST /credit-notes/{id}/ksef/recover)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function recoverCreditNoteFromKsef(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/credit-notes/{id}/ksef/recover', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get KSeF submission status (GET /credit-notes/{id}/ksef)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getCreditNoteKsefState(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/credit-notes/{id}/ksef', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Submit or resume a KSeF invoice (POST /credit-notes/{id}/ksef/submit)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function submitCreditNoteToKsef(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/credit-notes/{id}/ksef/submit', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Download verified KSeF UPO (GET /credit-notes/{id}/ksef/upo)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function getCreditNoteKsefUpo(string $id, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/credit-notes/{id}/ksef/upo', ['path' => ['id' => $id], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * List all credit notes (GET /credit-notes)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/credit-notes', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new credit note (POST /credit-notes)
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/credit-notes', ['query' => $query, 'json' => $body, 'options' => $options]);
    }

    /**
     * Create credit note with pre-calculated totals (POST /credit-notes/custom)
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function createCustom(array $body, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/credit-notes/custom', ['query' => $query, 'json' => $body, 'options' => $options]);
    }

    /**
     * Get credit note by ID (GET /credit-notes/{id})
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/credit-notes/{id}', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Update a credit note (PATCH /credit-notes/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/credit-notes/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Download credit note as XRechnung XML (GET /credit-notes/{id}/xrechnung)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function downloadCreditNoteXRechnung(string $id, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/credit-notes/{id}/xrechnung', ['path' => ['id' => $id], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Download credit note as ZUGFeRD PDF (GET /credit-notes/{id}/zugferd)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function downloadCreditNoteZugferd(string $id, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/credit-notes/{id}/zugferd', ['path' => ['id' => $id], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Get credit note version history (GET /credit-notes/{id}/versions)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getVersions(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/credit-notes/{id}/versions', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get specific credit note version (GET /credit-notes/{id}/versions/{version})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getVersion(string $id, int $version, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/credit-notes/{id}/versions/{version}', ['path' => ['id' => $id, 'version' => $version], 'options' => $options]);
    }

    /**
     * Render credit note preview (POST /credit-notes/render)
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function renderCreditNotePreview(array $body, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('POST', '/credit-notes/render', ['query' => $query, 'json' => $body, 'expected' => 'text', 'options' => $options]);
    }

    /**
     * Fiscalize an old credit note (deprecated) (POST /credit-notes/{id}/fiscalize)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function fiscalizeCreditNote(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/credit-notes/{id}/fiscalize', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Void a credit note (POST /credit-notes/{id}/void)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function void(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/credit-notes/{id}/void', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

}
