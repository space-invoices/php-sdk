<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Subscriptions API resource (@generated). DO NOT EDIT. */
final class SubscriptionsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get current subscription and usage (GET /subscriptions)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getCurrent(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/subscriptions', ['options' => $options]);
    }

    /**
     * Update spending limit (PATCH /subscriptions/spending-limit)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/subscriptions/spending-limit', ['json' => $body, 'options' => $options]);
    }

    /**
     * Check if account can create new entity (GET /subscriptions/check-entity-limit)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function checkEntityLimit(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/subscriptions/check-entity-limit', ['options' => $options]);
    }

}
