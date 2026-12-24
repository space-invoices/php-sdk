<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated e-SLOG API resource (@generated). DO NOT EDIT. */
final class ESlogResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Validate document for e-SLOG (POST /eslog/{documentId}/validate)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function validate(string $documentId, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/eslog/{documentId}/validate', ['path' => ['documentId' => $documentId], 'query' => $query, 'options' => $options]);
    }

    /**
     * Download e-SLOG XML (GET /eslog/{documentId}/download)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function download(string $documentId, array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/eslog/{documentId}/download', ['path' => ['documentId' => $documentId], 'query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

}
