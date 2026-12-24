<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated FURS Premises API resource (@generated). DO NOT EDIT. */
final class FursPremisesResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List all business premises (GET /fiscalization/furs/premises)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return list<array<string, mixed>>
     */
    public function listFursBusinessPremises(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/furs/premises', ['options' => $options]);
    }

    /**
     * Get a business premise (GET /fiscalization/furs/premises/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getFursBusinessPremise(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fiscalization/furs/premises/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update a business premise (PATCH /fiscalization/furs/premises/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/fiscalization/furs/premises/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Register real estate premise (POST /fiscalization/furs/premises/real-estate)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function registerFursRealEstatePremise(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/furs/premises/real-estate', ['json' => $body, 'options' => $options]);
    }

    /**
     * Register movable premise (POST /fiscalization/furs/premises/movable)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function registerFursMovablePremise(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/furs/premises/movable', ['json' => $body, 'options' => $options]);
    }

    /**
     * Close business premise (POST /fiscalization/furs/premises/{id}/close)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function closeFursBusinessPremise(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fiscalization/furs/premises/{id}/close', ['path' => ['id' => $id], 'options' => $options]);
    }

}
