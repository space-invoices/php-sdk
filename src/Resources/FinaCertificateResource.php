<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\FileUpload;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated FINA Certificate API resource (@generated). DO NOT EDIT. */
final class FinaCertificateResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get certificate metadata (GET /fiscalization/fina/settings/certificate)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getFinaCertificate(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/fina/settings/certificate', ['options' => $options]);
    }

    /**
     * Upload FINA certificate (POST /fiscalization/fina/settings/certificate)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function uploadFinaCertificate(FileUpload|string $file, string $passphrase, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/fina/settings/certificate', ['files' => ['file' => $file], 'form' => ['passphrase' => $passphrase], 'options' => $options]);
    }

    /**
     * Delete FINA certificate (DELETE /fiscalization/fina/settings/certificate)
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/fiscalization/fina/settings/certificate', ['expected' => 'void', 'options' => $options]);
    }

}
