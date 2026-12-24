<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated PT ATCUD Series API resource (@generated). DO NOT EDIT. */
final class PtAtcudSeriesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List PT ATCUD series (GET /fiscalization/pt/atcud-series)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/pt/atcud-series', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create PT ATCUD series (POST /fiscalization/pt/atcud-series)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/pt/atcud-series', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get PT ATCUD series (GET /fiscalization/pt/atcud-series/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/pt/atcud-series/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get active PT ATCUD series (POST /fiscalization/pt/atcud-series/active)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return list<array<string, mixed>>
     */
    public function getActive(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/pt/atcud-series/active', ['query' => $query, 'options' => $options]);
    }

    /**
     * Retire PT ATCUD series (POST /fiscalization/pt/atcud-series/{id}/retire)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function retirePtAtcudSeries(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/pt/atcud-series/{id}/retire', ['path' => ['id' => $id], 'options' => $options]);
    }

}
