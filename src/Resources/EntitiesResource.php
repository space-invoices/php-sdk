<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Entities API resource (@generated). DO NOT EDIT. */
final class EntitiesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get Hungarian NAV settings (GET /entities/{id}/nav)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function retrieveEntityNavSettings(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/entities/{id}/nav', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update Hungarian NAV settings (PATCH /entities/{id}/nav)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function modifyEntityNavSettings(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/entities/{id}/nav', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Store Hungarian NAV technical user credentials (PUT /entities/{id}/nav/credentials)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function storeEntityNavCredentials(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/entities/{id}/nav/credentials', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete Hungarian NAV technical user credentials (DELETE /entities/{id}/nav/credentials)
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function removeEntityNavCredentials(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/entities/{id}/nav/credentials', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Re-verify stored Hungarian NAV technical user credentials (POST /entities/{id}/nav/credentials/verify)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function verifyEntityNavCredentials(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/entities/{id}/nav/credentials/verify', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get Poland KSeF setup (GET /entities/{id}/ksef)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getEntityKsefSetup(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/entities/{id}/ksef', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update Poland KSeF setup (PUT /entities/{id}/ksef)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function putEntityKsefSettings(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/entities/{id}/ksef', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Store a Poland KSeF token (PUT /entities/{id}/ksef/credentials)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function putEntityKsefCredential(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/entities/{id}/ksef/credentials', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Remove a Poland KSeF token (DELETE /entities/{id}/ksef/credentials)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function removeEntityKsefCredential(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('DELETE', '/entities/{id}/ksef/credentials', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * List all entities (GET /entities)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/entities', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new entity (POST /entities)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/entities', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get entity by ID (GET /entities/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/entities/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update an entity (PUT /entities/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/entities/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Enable an entity (POST /entities/{id}/enable)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function enableEntity(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/entities/{id}/enable', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Disable an entity (POST /entities/{id}/disable)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function disableEntity(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/entities/{id}/disable', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get entity sender email configuration (GET /entities/{id}/email-sender)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getEntityEmailSender(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/entities/{id}/email-sender', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Set entity sender email (PUT /entities/{id}/email-sender)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function putEntityEmailSender(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/entities/{id}/email-sender', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Clear entity sender email (DELETE /entities/{id}/email-sender)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function delete(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('DELETE', '/entities/{id}/email-sender', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Recheck entity sender email verification (POST /entities/{id}/email-sender/recheck)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function recheckEntityEmailSender(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/entities/{id}/email-sender/recheck', ['path' => ['id' => $id], 'options' => $options]);
    }

}
