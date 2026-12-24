<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\FileUpload;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Expenses API resource (@generated). DO NOT EDIT. */
final class ExpensesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List expenses (GET /expenses)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/expenses', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create expense (POST /expenses)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/expenses', ['json' => $body, 'options' => $options]);
    }

    /**
     * Create expense with pre-calculated totals (POST /expenses/custom)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function createCustom(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/expenses/custom', ['json' => $body, 'options' => $options]);
    }

    /**
     * Export expenses to Excel (GET /expenses/export)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportExpenses(array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/expenses/export', ['query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Get expenses by financial category (GET /expenses/report)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getExpenseCategoryReport(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/expenses/report', ['query' => $query, 'options' => $options]);
    }

    /**
     * Get expense recognition settings (GET /expenses/recognition/settings)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getRecognitionSettings(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/expenses/recognition/settings', ['options' => $options]);
    }

    /**
     * Update expense recognition settings (PATCH /expenses/recognition/settings)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateRecognitionSettings(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/expenses/recognition/settings', ['json' => $body, 'options' => $options]);
    }

    /**
     * Backfill expense recognition entries (POST /expenses/recognition/backfill)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function backfillExpenseRecognition(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/expenses/recognition/backfill', ['json' => $body, 'options' => $options]);
    }

    /**
     * Start expense recognition from a document file (POST /expenses/recognitions)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function createRecognition(FileUpload|string $file, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/expenses/recognitions', ['files' => ['file' => $file], 'options' => $options]);
    }

    /**
     * Get expense recognition job by ID (GET /expenses/recognitions/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getRecognition(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/expenses/recognitions/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Retry recognition after a transient failure (POST /expenses/recognitions/{id}/retry)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function retryRecognition(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/expenses/recognitions/{id}/retry', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get expense inbound email address (GET /expenses/inbound-email)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getExpenseInboundEmail(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/expenses/inbound-email', ['options' => $options]);
    }

    /**
     * Create or rotate expense inbound email address (POST /expenses/inbound-email)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function rotateExpenseInboundEmail(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/expenses/inbound-email', ['options' => $options]);
    }

    /**
     * Disable expense inbound email address (DELETE /expenses/inbound-email)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function disableExpenseInboundEmail(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('DELETE', '/expenses/inbound-email', ['options' => $options]);
    }

    /**
     * List expense inbound email messages (GET /expenses/inbound-email/messages)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listExpenseInboundEmailMessages(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/expenses/inbound-email/messages', ['query' => $query, 'options' => $options]);
    }

    /**
     * Preview an expense import from a shared document link (POST /expenses/imports/shareable/preview)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function previewImportFromShareableLink(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/expenses/imports/shareable/preview', ['json' => $body, 'options' => $options]);
    }

    /**
     * Import an expense from a shared document link (POST /expenses/imports/shareable)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function importFromShareableLink(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/expenses/imports/shareable', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get the latest recognition job for an expense (GET /expenses/{id}/recognition)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getLatestRecognition(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/expenses/{id}/recognition', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get expense by ID (GET /expenses/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/expenses/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update expense (PATCH /expenses/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/expenses/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete expense (DELETE /expenses/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/expenses/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Void expense (POST /expenses/{id}/void)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function void(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/expenses/{id}/void', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Restore (un-void) an expense (POST /expenses/{id}/restore)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function restoreExpense(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/expenses/{id}/restore', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Defer expense to the month its invoice arrives (POST /expenses/{id}/defer)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function deferExpense(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/expenses/{id}/defer', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * List expense attachments (GET /expenses/{id}/attachments)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getExpenseAttachments(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/expenses/{id}/attachments', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Upload expense attachment (POST /expenses/{id}/attachments)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function uploadExpenseAttachment(string $id, FileUpload|string $file, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/expenses/{id}/attachments', ['path' => ['id' => $id], 'files' => ['file' => $file], 'options' => $options]);
    }

    /**
     * Delete expense attachment (DELETE /expenses/{id}/attachments/{fileId})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function deleteExpenseAttachment(string $id, string $fileId, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/expenses/{id}/attachments/{fileId}', ['path' => ['id' => $id, 'fileId' => $fileId], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * List payments affecting an expense (GET /expenses/{id}/payments)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getExpensePayments(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/expenses/{id}/payments', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Create a payment for an expense (POST /expenses/{id}/payments)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function createExpensePayment(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/expenses/{id}/payments', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

}
