<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Recurring Invoices API resource (@generated). DO NOT EDIT. */
final class RecurringInvoicesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List all recurring invoices (GET /recurring-invoices)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/recurring-invoices', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a recurring invoice (POST /recurring-invoices)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/recurring-invoices', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get recurring invoice by ID (GET /recurring-invoices/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/recurring-invoices/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update a recurring invoice (PATCH /recurring-invoices/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/recurring-invoices/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete a recurring invoice (DELETE /recurring-invoices/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/recurring-invoices/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Restore a deleted recurring invoice (POST /recurring-invoices/{id}/restore)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function restoreRecurringInvoice(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/recurring-invoices/{id}/restore', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Permanently delete a recurring invoice (DELETE /recurring-invoices/{id}/permanent)
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function permanentDeleteRecurringInvoice(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/recurring-invoices/{id}/permanent', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Pause a recurring invoice (POST /recurring-invoices/{id}/pause)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function pauseRecurringInvoice(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/recurring-invoices/{id}/pause', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Resume a paused recurring invoice (POST /recurring-invoices/{id}/resume)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function resumeRecurringInvoice(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/recurring-invoices/{id}/resume', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Manually trigger invoice generation (POST /recurring-invoices/{id}/trigger)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function triggerRecurringInvoice(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/recurring-invoices/{id}/trigger', ['path' => ['id' => $id], 'options' => $options]);
    }

}
