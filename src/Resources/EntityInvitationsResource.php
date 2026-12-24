<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Entity Invitations API resource (@generated). DO NOT EDIT. */
final class EntityInvitationsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List entity invitations (GET /entities/invitations)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listEntityInvitations(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/entities/invitations', ['options' => $options]);
    }

    /**
     * Get entity invitation (GET /entities/invitations/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getEntityInvitation(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/entities/invitations/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Cancel invitation (DELETE /entities/invitations/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function cancelEntityInvitation(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('DELETE', '/entities/invitations/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Resend invitation (POST /entities/invitations/{id}/resend)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function resendEntityInvitation(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/entities/invitations/{id}/resend', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Preview invitation (GET /invitations/preview)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function preview(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/invitations/preview', ['query' => $query, 'options' => $options]);
    }

    /**
     * Accept invitation (POST /invitations/accept)
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function acceptEntityInvitation(array $body, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/invitations/accept', ['query' => $query, 'json' => $body, 'options' => $options]);
    }

}
