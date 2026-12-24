<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Email API resource (@generated). DO NOT EDIT. */
final class EmailResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Send email with optional PDF attachment (POST /email/send)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function sendEmail(?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/email/send', ['json' => $body, 'options' => $options]);
    }

}
