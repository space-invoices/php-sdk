<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Index API resource (@generated). DO NOT EDIT. */
final class IndexResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * GET /
     * @param RequestOptions|array<string, mixed>|null $options
     * @return mixed
     */
    public function getIndex(RequestOptions|array|null $options = null): mixed
    {
        return $this->transport->request('GET', '/', ['expected' => 'any', 'options' => $options]);
    }

}
