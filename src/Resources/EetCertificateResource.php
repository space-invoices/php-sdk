<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\FileUpload;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated EET Certificate API resource (@generated). DO NOT EDIT. */
final class EetCertificateResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get certificate metadata (GET /fiscalization/eet/settings/certificate)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getEetCertificate(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/eet/settings/certificate', ['options' => $options]);
    }

    /**
     * Upload EET certificate (POST /fiscalization/eet/settings/certificate)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function uploadEetCertificate(FileUpload|string $file, string $passphrase, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/eet/settings/certificate', ['files' => ['file' => $file], 'form' => ['passphrase' => $passphrase], 'options' => $options]);
    }

    /**
     * Delete EET certificate (DELETE /fiscalization/eet/settings/certificate)
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/fiscalization/eet/settings/certificate', ['expected' => 'void', 'options' => $options]);
    }

}
