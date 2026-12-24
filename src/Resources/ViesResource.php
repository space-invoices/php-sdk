<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated VIES API resource (@generated). DO NOT EDIT. */
final class ViesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Check VIES status (deprecated) (POST /vies/check)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function checkVies(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/vies/check', ['json' => $body, 'options' => $options]);
    }

}
