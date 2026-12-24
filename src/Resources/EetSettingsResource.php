<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated EET Settings API resource (@generated). DO NOT EDIT. */
final class EetSettingsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get EET settings (GET /fiscalization/eet/settings)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/eet/settings', ['options' => $options]);
    }

    /**
     * Update EET settings (PUT /fiscalization/eet/settings)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/fiscalization/eet/settings', ['json' => $body, 'options' => $options]);
    }

}
