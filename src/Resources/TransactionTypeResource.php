<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Transaction Type API resource (@generated). DO NOT EDIT. */
final class TransactionTypeResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Check transaction type (POST /transaction-type/check)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function checkTransactionType(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/transaction-type/check', ['json' => $body, 'options' => $options]);
    }

}
