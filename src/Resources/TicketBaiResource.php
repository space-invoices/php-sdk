<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\FileUpload;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated TicketBAI API resource (@generated). DO NOT EDIT. */
final class TicketBaiResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get TicketBAI setup and readiness (GET /fiscalization/ticketbai/settings)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getSettings(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/ticketbai/settings', ['options' => $options]);
    }

    /**
     * Prepare or activate TicketBAI (PUT /fiscalization/ticketbai/settings)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateSettings(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/fiscalization/ticketbai/settings', ['json' => $body, 'options' => $options]);
    }

    /**
     * Upload TicketBAI signing and submission certificate (POST /fiscalization/ticketbai/settings/certificate)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function uploadCertificate(FileUpload|string $file, string $passphrase, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/ticketbai/settings/certificate', ['files' => ['file' => $file], 'form' => ['passphrase' => $passphrase], 'options' => $options]);
    }

    /**
     * Get TicketBAI delivery state and recent attempts (GET /fiscalization/ticketbai/records/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getRecord(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/ticketbai/records/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Download the original signed TicketBAI XML (GET /fiscalization/ticketbai/records/{id}/xml)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function downloadRecordXml(string $id, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/fiscalization/ticketbai/records/{id}/xml', ['path' => ['id' => $id], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Retry a safely retryable TicketBAI delivery (POST /fiscalization/ticketbai/records/{id}/retry)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function retryRecord(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/ticketbai/records/{id}/retry', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Query the authority to reconcile TicketBAI delivery (POST /fiscalization/ticketbai/records/{id}/reconcile)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function reconcileRecord(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/ticketbai/records/{id}/reconcile', ['path' => ['id' => $id], 'options' => $options]);
    }

}
