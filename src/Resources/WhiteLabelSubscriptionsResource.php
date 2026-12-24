<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated White-Label Subscriptions API resource (@generated). DO NOT EDIT. */
final class WhiteLabelSubscriptionsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get current subscription (GET /white-label-subscriptions)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getCurrentWLSubscription(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/white-label-subscriptions', ['options' => $options]);
    }

    /**
     * Get available plans (GET /white-label-subscriptions/plans)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/white-label-subscriptions/plans', ['options' => $options]);
    }

    /**
     * Check feature access (GET /white-label-subscriptions/check-feature/{feature})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function checkWLFeature(string $feature, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/white-label-subscriptions/check-feature/{feature}', ['path' => ['feature' => $feature], 'options' => $options]);
    }

    /**
     * Check resource limit (GET /white-label-subscriptions/check-limit/{resource})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function checkWLLimit(string $resource, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/white-label-subscriptions/check-limit/{resource}', ['path' => ['resource' => $resource], 'options' => $options]);
    }

    /**
     * Update billing email (PATCH /white-label-subscriptions/billing-email)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/white-label-subscriptions/billing-email', ['json' => $body, 'options' => $options]);
    }

}
