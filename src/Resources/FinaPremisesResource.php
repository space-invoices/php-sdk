<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated FINA Premises API resource (@generated). DO NOT EDIT. */
final class FinaPremisesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List business premises (GET /fiscalization/fina/premises)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return list<array<string, mixed>>
     */
    public function listFinaPremises(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/fina/premises', ['options' => $options]);
    }

    /**
     * Create business premise (POST /fiscalization/fina/premises)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/fina/premises', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get business premise (GET /fiscalization/fina/premises/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getFinaPremise(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/fina/premises/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update business premise (PATCH /fiscalization/fina/premises/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/fiscalization/fina/premises/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete business premise (DELETE /fiscalization/fina/premises/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function delete(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('DELETE', '/fiscalization/fina/premises/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

}
