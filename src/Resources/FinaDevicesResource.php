<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated FINA Devices API resource (@generated). DO NOT EDIT. */
final class FinaDevicesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List electronic devices (GET /fiscalization/fina/premises/{id}/devices)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return list<array<string, mixed>>
     */
    public function listFinaDevices(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/fina/premises/{id}/devices', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Register electronic device (POST /fiscalization/fina/premises/{id}/devices)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function registerFinaDevice(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/fina/premises/{id}/devices', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Get electronic device (GET /fiscalization/fina/devices/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getFinaDevice(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/fina/devices/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update electronic device (PATCH /fiscalization/fina/devices/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/fiscalization/fina/devices/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete electronic device (DELETE /fiscalization/fina/devices/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function delete(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('DELETE', '/fiscalization/fina/devices/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

}
