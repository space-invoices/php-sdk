<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Entity Stats API resource (@generated). DO NOT EDIT. */
final class EntityStatsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Query entity stats (batch) (POST /stats/query)
     * @param list<mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function queryEntityStats(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/stats/query', ['json' => $body, 'json_shape' => 'array', 'options' => $options]);
    }

}
