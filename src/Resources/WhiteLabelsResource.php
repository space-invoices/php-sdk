<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated White Labels API resource (@generated). DO NOT EDIT. */
final class WhiteLabelsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get current white-label configuration (GET /white-labels/current)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getCurrentWhiteLabel(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/white-labels/current', ['options' => $options]);
    }

    /**
     * Get white-label configuration for the current authenticated account (GET /white-labels/me)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getMyWhiteLabel(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/white-labels/me', ['options' => $options]);
    }

}
