<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated FURS Settings API resource (@generated). DO NOT EDIT. */
final class FursSettingsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get FURS settings (GET /fiscalization/furs/settings)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/furs/settings', ['options' => $options]);
    }

    /**
     * Update FURS settings (PUT /fiscalization/furs/settings)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/fiscalization/furs/settings', ['json' => $body, 'options' => $options]);
    }

}
