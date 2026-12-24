<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Stripe App API resource (@generated). DO NOT EDIT. */
final class StripeAppResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Start marketplace OAuth flow (POST /stripe-app/marketplace-authorize)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function stripeAppMarketplaceAuthorize(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/stripe-app/marketplace-authorize', ['json' => $body, 'options' => $options]);
    }

    /**
     * Complete Stripe App connection (POST /stripe-app/connect)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function stripeAppConnect(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/stripe-app/connect', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get entity Stripe connection (GET /stripe-app/entity-connection)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function stripeAppEntityGetConnection(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/stripe-app/entity-connection', ['options' => $options]);
    }

    /**
     * Disconnect entity Stripe connection (DELETE /stripe-app/entity-connection)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function stripeAppEntityDisconnect(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('DELETE', '/stripe-app/entity-connection', ['options' => $options]);
    }

    /**
     * Get entity Stripe settings (GET /stripe-app/entity-settings)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function stripeAppEntityGetSettings(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/stripe-app/entity-settings', ['options' => $options]);
    }

    /**
     * Update entity Stripe settings (PATCH /stripe-app/entity-settings)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function stripeAppEntityUpdateSettings(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/stripe-app/entity-settings', ['json' => $body, 'options' => $options]);
    }

}
