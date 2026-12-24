<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Tax Rate Estimates API resource (@generated). DO NOT EDIT. */
final class TaxRateEstimatesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List US tax rate estimates (GET /tax-rate-estimates/us)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listUsTaxRateEstimates(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/tax-rate-estimates/us', ['query' => $query, 'options' => $options]);
    }

}
