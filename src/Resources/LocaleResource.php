<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Locale API resource (@generated). DO NOT EDIT. */
final class LocaleResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * GET /locale/detect
     * @param RequestOptions|array<string, mixed>|null $options
     * @return mixed
     */
    public function detectLocale(RequestOptions|array|null $options = null): mixed
    {
        return $this->transport->request('GET', '/locale/detect', ['expected' => 'any', 'options' => $options]);
    }

}
