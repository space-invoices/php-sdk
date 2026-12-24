<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Documents API resource (@generated). DO NOT EDIT. */
final class DocumentsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Preview next document number (GET /documents/next-number)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getNextNumber(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/documents/next-number', ['query' => $query, 'options' => $options]);
    }

    /**
     * Preview document calculation (POST /documents/calculate)
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function calculateDocumentPreview(array $body, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/documents/calculate', ['query' => $query, 'json' => $body, 'options' => $options]);
    }

    /**
     * Finalize a draft document (POST /documents/{id}/finalize)
     * @param array<string, mixed>|null $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function finalizeDocument(string $id, ?array $body = null, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/documents/{id}/finalize', ['path' => ['id' => $id], 'query' => $query, 'json' => $body, 'options' => $options]);
    }

    /**
     * Fiscalize a document or retry fiscalization (POST /documents/{id}/fiscalize)
     * @param array<string, mixed>|null $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function fiscalizeDocument(string $id, ?array $body = null, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/documents/{id}/fiscalize', ['path' => ['id' => $id], 'query' => $query, 'json' => $body, 'options' => $options]);
    }

    /**
     * Register fiscalized document output (POST /documents/{id}/register-output)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function registerDocumentOutput(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/documents/{id}/register-output', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Delete a draft document (DELETE /documents/{id})
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, array $query = [], RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/documents/{id}', ['path' => ['id' => $id], 'query' => $query, 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Restore a deleted document (POST /documents/{id}/restore)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function restoreDocument(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/documents/{id}/restore', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Permanently delete a document (DELETE /documents/{id}/permanent)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function permanentDeleteDocument(string $id, array $query = [], RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/documents/{id}/permanent', ['path' => ['id' => $id], 'query' => $query, 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Send document via email (POST /documents/{id}/send)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function sendDocument(string $id, ?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/documents/{id}/send', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Get shareable token (GET /documents/{id}/share)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getShareableId(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/documents/{id}/share', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Make document shareable (POST /documents/{id}/share)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function shareDocument(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/documents/{id}/share', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Unshare document (DELETE /documents/{id}/share)
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function unshareDocument(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/documents/{id}/share', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

}
