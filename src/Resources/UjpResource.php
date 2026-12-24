<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated UJP API resource (@generated). DO NOT EDIT. */
final class UjpResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Download UJP package (GET /documents/{id}/ujp)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function download(string $id, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/documents/{id}/ujp', ['path' => ['id' => $id], 'expected' => 'binary', 'options' => $options]);
    }

}
