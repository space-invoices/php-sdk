<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\FileUpload;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated VeriFactu API resource (@generated). DO NOT EDIT. */
final class VeriFactuResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get VeriFactu settings (GET /fiscalization/verifactu/settings)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getSettings(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/verifactu/settings', ['options' => $options]);
    }

    /**
     * Update VeriFactu settings (PUT /fiscalization/verifactu/settings)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateSettings(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/fiscalization/verifactu/settings', ['json' => $body, 'options' => $options]);
    }

    /**
     * Upload AEAT certificate (POST /fiscalization/verifactu/settings/certificate)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function uploadVerifactuSettingsCertificate(FileUpload|string $file, string $passphrase, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/verifactu/settings/certificate', ['files' => ['file' => $file], 'form' => ['passphrase' => $passphrase], 'options' => $options]);
    }

    /**
     * Upload AEAT certificate (deprecated alias) (POST /fiscalization/verifactu/certificate)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function uploadCertificate(FileUpload|string $file, string $passphrase, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/verifactu/certificate', ['files' => ['file' => $file], 'form' => ['passphrase' => $passphrase], 'options' => $options]);
    }

    /**
     * Get fiscal submission evidence (GET /fiscalization/verifactu/records/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getEvidence(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/verifactu/records/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Retry an unconfirmed fiscal submission (POST /fiscalization/verifactu/records/{id}/retry)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function retryRecord(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/verifactu/records/{id}/retry', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Correct fiscal record data (POST /fiscalization/verifactu/records/{id}/correct)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function correctRecord(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/verifactu/records/{id}/correct', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Cancel an invoice issued in error (POST /fiscalization/verifactu/records/{id}/cancel)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function cancelRecord(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/verifactu/records/{id}/cancel', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Get VeriFactu representative enrollment (GET /accounts/verifactu/request)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getVerifactuRepresentativeEnrollment(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/accounts/verifactu/request', ['query' => $query, 'options' => $options]);
    }

    /**
     * Request VeriFactu representative enrollment (POST /accounts/verifactu/request)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function requestVerifactuRepresentativeEnrollment(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/accounts/verifactu/request', ['query' => $query, 'options' => $options]);
    }

}
