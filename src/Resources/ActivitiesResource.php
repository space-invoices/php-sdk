<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Activities API resource (@generated). DO NOT EDIT. */
final class ActivitiesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List activities (GET /activities)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/activities', ['query' => $query, 'options' => $options]);
    }

}
