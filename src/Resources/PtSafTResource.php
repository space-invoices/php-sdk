<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated PT SAF-T API resource (@generated). DO NOT EDIT. */
final class PtSafTResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Generate PT SAF-T report (GET /fiscalization/pt/saft/report)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function generateReport(array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/fiscalization/pt/saft/report', ['query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

}
