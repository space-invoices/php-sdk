<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated FINA Settings API resource (@generated). DO NOT EDIT. */
final class FinaSettingsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get FINA settings (GET /fiscalization/fina/settings)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/fina/settings', ['options' => $options]);
    }

    /**
     * Update FINA settings (PUT /fiscalization/fina/settings)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/fiscalization/fina/settings', ['json' => $body, 'options' => $options]);
    }

}
