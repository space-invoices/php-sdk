<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\FileUpload;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Files API resource (@generated). DO NOT EDIT. */
final class FilesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List all files (GET /files)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/files', ['query' => $query, 'options' => $options]);
    }

    /**
     * Upload a file (POST /files)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function uploadFile(FileUpload|string $file, string $category, string|null $documentId = null, string|null $accountPayableId = null, string|null $businessUnitId = null, string|null $expenseId = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/files', ['files' => ['file' => $file], 'form' => ['category' => $category, 'document_id' => $documentId, 'account_payable_id' => $accountPayableId, 'business_unit_id' => $businessUnitId, 'expense_id' => $expenseId], 'options' => $options]);
    }

    /**
     * Get file metadata by ID (GET /files/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/files/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Delete a file (DELETE /files/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/files/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

}
