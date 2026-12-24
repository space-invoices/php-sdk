<?php

declare(strict_types=1);

namespace SpaceInvoices\Http;

interface TransportInterface
{
    /**
     * @param array<string, string> $headers
     * @param array<string, FileUpload>|null $files
     * @param array<string, string>|null $formData
     */
    public function send(
        string $method,
        string $url,
        array $headers,
        ?string $rawBody,
        ?array $files,
        ?array $formData,
        float $timeout,
    ): HttpResponse;
}
