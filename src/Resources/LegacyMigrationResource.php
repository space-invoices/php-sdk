<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Legacy Migration API resource (@generated). DO NOT EDIT. */
final class LegacyMigrationResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Authenticate with legacy API (POST /legacy-migration/auth)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function legacyMigrationAuth(?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/legacy-migration/auth', ['json' => $body, 'options' => $options]);
    }

    /**
     * Inspect a legacy migration organization (GET /legacy-migration/organizations/{legacyOrgId})
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getLegacyMigrationOrganization(string $legacyOrgId, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/legacy-migration/organizations/{legacyOrgId}', ['path' => ['legacyOrgId' => $legacyOrgId], 'query' => $query, 'options' => $options]);
    }

    /**
     * List migration jobs (GET /legacy-migration/jobs)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listMigrationJobs(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/legacy-migration/jobs', ['options' => $options]);
    }

    /**
     * Create migration job (POST /legacy-migration/jobs)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/legacy-migration/jobs', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get migration job status (GET /legacy-migration/jobs/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getMigrationJob(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/legacy-migration/jobs/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

}
