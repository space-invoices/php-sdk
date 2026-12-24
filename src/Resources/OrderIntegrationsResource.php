<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Order Integrations API resource (@generated). DO NOT EDIT. */
final class OrderIntegrationsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Start Shopify OAuth flow (POST /order-integrations/shopify/authorize)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function authorizeShopify(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/order-integrations/shopify/authorize', ['json' => $body, 'options' => $options]);
    }

    /**
     * Start WooCommerce authorization (POST /order-integrations/woocommerce/authorize)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function authorizeWooCommerce(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/order-integrations/woocommerce/authorize', ['json' => $body, 'options' => $options]);
    }

    /**
     * Start Magento authorization (POST /order-integrations/magento/authorize)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function authorizeMagento(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/order-integrations/magento/authorize', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get Magento authorization status (GET /order-integrations/magento/authorizations/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getMagentoAuthorization(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/order-integrations/magento/authorizations/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Resume Shopify install after app launch (POST /order-integrations/shopify/resume-install)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function resumeShopifyInstall(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/order-integrations/shopify/resume-install', ['json' => $body, 'options' => $options]);
    }

    /**
     * Promote an additional Shopify store to primary billing (POST /order-integrations/{id}/promote-shopify-billing)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function promoteShopifyBilling(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/order-integrations/{id}/promote-shopify-billing', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Sync Shopify orders (POST /order-integrations/{id}/sync-shopify)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function syncShopifyOrders(string $id, ?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/order-integrations/{id}/sync-shopify', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Sync integration orders (POST /order-integrations/{id}/sync)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function syncOrderIntegration(string $id, ?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/order-integrations/{id}/sync', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Connect a custom store (POST /order-integrations/custom/connect)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function connectCustomStore(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/order-integrations/custom/connect', ['json' => $body, 'options' => $options]);
    }

    /**
     * Rotate a custom store signing secret (POST /order-integrations/{id}/custom/rotate-secret)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function rotateCustomStoreSecret(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/order-integrations/{id}/custom/rotate-secret', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Push a custom store order (POST /order-integrations/{id}/orders)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function pushCustomStoreOrder(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/order-integrations/{id}/orders', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * List all order integrations (GET /order-integrations)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/order-integrations', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new order integration (POST /order-integrations)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/order-integrations', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get order integration by ID (GET /order-integrations/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/order-integrations/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update an order integration (PATCH /order-integrations/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/order-integrations/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete an order integration (DELETE /order-integrations/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/order-integrations/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

}
