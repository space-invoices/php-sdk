<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Company Registry API resource (@generated). DO NOT EDIT. */
final class CompanyRegistryResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Search company registry (GET /company-registry/search)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function searchCompanyRegistry(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/company-registry/search', ['query' => $query, 'options' => $options]);
    }

    /**
     * Get supported countries (GET /company-registry/countries)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/company-registry/countries', ['options' => $options]);
    }

}
