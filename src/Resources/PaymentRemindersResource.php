<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Payment Reminders API resource (@generated). DO NOT EDIT. */
final class PaymentRemindersResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Send payment reminder (POST /payment-reminders/send)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function sendPaymentReminder(?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/payment-reminders/send', ['json' => $body, 'options' => $options]);
    }

    /**
     * List payment reminder history (GET /payment-reminders)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/payment-reminders', ['query' => $query, 'options' => $options]);
    }

}
