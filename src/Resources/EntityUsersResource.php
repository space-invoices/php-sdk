<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Entity Users API resource (@generated). DO NOT EDIT. */
final class EntityUsersResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List entity users (GET /entities/users)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/entities/users', ['query' => $query, 'options' => $options]);
    }

    /**
     * Add user to entity (POST /entities/users)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function addEntityUser(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/entities/users', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get entity user access state (GET /entities/users/access)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getAccess(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/entities/users/access', ['options' => $options]);
    }

    /**
     * Update user role or metadata (PATCH /entities/users/{user_id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $userId, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/entities/users/{user_id}', ['path' => ['user_id' => $userId], 'json' => $body, 'options' => $options]);
    }

    /**
     * Remove user from entity (DELETE /entities/users/{user_id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function removeEntityUser(string $userId, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('DELETE', '/entities/users/{user_id}', ['path' => ['user_id' => $userId], 'options' => $options]);
    }

    /**
     * Generate user access token (POST /entities/users/{user_id}/token)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function generateEntityUserToken(string $userId, ?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/entities/users/{user_id}/token', ['path' => ['user_id' => $userId], 'json' => $body, 'options' => $options]);
    }

}
