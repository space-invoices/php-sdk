<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Currency API resource (@generated). DO NOT EDIT. */
final class CurrencyResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Look up an exchange rate (GET /currency/exchange-rate)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getExchangeRate(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/currency/exchange-rate', ['query' => $query, 'options' => $options]);
    }

}
