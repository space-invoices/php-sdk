<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Revenue Recognition API resource (@generated). DO NOT EDIT. */
final class RevenueRecognitionResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get revenue recognition settings (GET /revenue-recognition/settings)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getSettings(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/revenue-recognition/settings', ['options' => $options]);
    }

    /**
     * Update revenue recognition settings (PATCH /revenue-recognition/settings)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateSettings(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/revenue-recognition/settings', ['json' => $body, 'options' => $options]);
    }

    /**
     * Backfill generated revenue recognition entries (POST /revenue-recognition/backfill)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function backfill(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/revenue-recognition/backfill', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get revenue recognition report (GET /revenue-recognition/report)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getReport(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/revenue-recognition/report', ['query' => $query, 'options' => $options]);
    }

    /**
     * Get revenue recognition report details (GET /revenue-recognition/details)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getDetails(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/revenue-recognition/details', ['query' => $query, 'options' => $options]);
    }

    /**
     * List revenue recognition report lines (GET /revenue-recognition/lines)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listLines(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/revenue-recognition/lines', ['query' => $query, 'options' => $options]);
    }

    /**
     * Get the revenue recognition schedule of a document (GET /revenue-recognition/documents/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getDocumentSchedule(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/revenue-recognition/documents/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

}
