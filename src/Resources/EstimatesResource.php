<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Estimates API resource (@generated). DO NOT EDIT. */
final class EstimatesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * View shareable estimate (GET /estimates/shareable/{shareableId})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getShareableEstimate(string $shareableId, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/estimates/shareable/{shareableId}', ['path' => ['shareableId' => $shareableId], 'options' => $options]);
    }

    /**
     * Get shareable estimate as HTML (GET /estimates/shareable/{shareableId}/html)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function getShareableEstimateHtml(string $shareableId, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('GET', '/estimates/shareable/{shareableId}/html', ['path' => ['shareableId' => $shareableId], 'query' => $query, 'expected' => 'text', 'options' => $options]);
    }

    /**
     * Download shareable estimate as PDF (GET /estimates/shareable/{shareableId}/pdf)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function getShareableEstimatePdf(string $shareableId, array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/estimates/shareable/{shareableId}/pdf', ['path' => ['shareableId' => $shareableId], 'query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Download shareable estimate as e-SLOG XML (GET /estimates/shareable/{shareableId}/eslog)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function getShareableEstimateEslog(string $shareableId, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/estimates/shareable/{shareableId}/eslog', ['path' => ['shareableId' => $shareableId], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * List all estimates (GET /estimates)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/estimates', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new estimate (POST /estimates)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/estimates', ['json' => $body, 'options' => $options]);
    }

    /**
     * Create estimate with pre-calculated totals (POST /estimates/custom)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function createCustom(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/estimates/custom', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get estimate by ID (GET /estimates/{id})
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/estimates/{id}', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Update an estimate (PATCH /estimates/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/estimates/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Get estimate version history (GET /estimates/{id}/versions)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getVersions(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/estimates/{id}/versions', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get specific estimate version (GET /estimates/{id}/versions/{version})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getVersion(string $id, int $version, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/estimates/{id}/versions/{version}', ['path' => ['id' => $id, 'version' => $version], 'options' => $options]);
    }

    /**
     * Render estimate preview (POST /estimates/render)
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return string
     */
    public function renderEstimatePreview(array $body, array $query = [], RequestOptions|array|null $options = null): string
    {
        return $this->transport->request('POST', '/estimates/render', ['query' => $query, 'json' => $body, 'expected' => 'text', 'options' => $options]);
    }

}
