<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Health API resource (@generated). DO NOT EDIT. */
final class HealthResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * GET /health/live
     * @param RequestOptions|array<string, mixed>|null $options
     * @return mixed
     */
    public function livenessCheck(RequestOptions|array|null $options = null): mixed
    {
        return $this->transport->request('GET', '/health/live', ['expected' => 'any', 'options' => $options]);
    }

    /**
     * GET /health/ready
     * @param RequestOptions|array<string, mixed>|null $options
     * @return mixed
     */
    public function readinessCheck(RequestOptions|array|null $options = null): mixed
    {
        return $this->transport->request('GET', '/health/ready', ['expected' => 'any', 'options' => $options]);
    }

    /**
     * GET /health
     * @param RequestOptions|array<string, mixed>|null $options
     * @return mixed
     */
    public function healthCheck(RequestOptions|array|null $options = null): mixed
    {
        return $this->transport->request('GET', '/health', ['expected' => 'any', 'options' => $options]);
    }

}
