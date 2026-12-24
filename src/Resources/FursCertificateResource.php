<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\FileUpload;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated FURS Certificate API resource (@generated). DO NOT EDIT. */
final class FursCertificateResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get certificate metadata (GET /fiscalization/furs/settings/certificate)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getFursCertificate(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/furs/settings/certificate', ['options' => $options]);
    }

    /**
     * Upload FURS certificate (POST /fiscalization/furs/settings/certificate)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function uploadFursCertificate(FileUpload|string $file, string $passphrase, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/furs/settings/certificate', ['files' => ['file' => $file], 'form' => ['passphrase' => $passphrase], 'options' => $options]);
    }

    /**
     * Delete FURS certificate (DELETE /fiscalization/furs/settings/certificate)
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/fiscalization/furs/settings/certificate', ['expected' => 'void', 'options' => $options]);
    }

}
