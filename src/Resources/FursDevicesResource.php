<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated FURS Devices API resource (@generated). DO NOT EDIT. */
final class FursDevicesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List electronic devices (GET /fiscalization/furs/premises/{id}/devices)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return list<array<string, mixed>>
     */
    public function listFursElectronicDevices(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/furs/premises/{id}/devices', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Register electronic device (POST /fiscalization/furs/premises/{id}/devices)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function registerFursElectronicDevice(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/furs/premises/{id}/devices', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Get an electronic device (GET /fiscalization/furs/devices/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getFursElectronicDevice(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/furs/devices/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update an electronic device (PATCH /fiscalization/furs/devices/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/fiscalization/furs/devices/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

}
