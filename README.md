# Space Invoices PHP SDK

Official PHP 8.1+ SDK for the [Space Invoices](https://spaceinvoices.com) API — invoicing, e-invoicing, and tax compliance infrastructure. Auto-generated from the same OpenAPI 3.1 contract as `@spaceinvoices/js-sdk`, with zero third-party runtime dependencies (`ext-curl`, `ext-json`), PSR-4 lazy resource loading, and PHPStan-friendly types.

> **Status: 0.x — pre-release.** Minor releases may evolve while the multi-language SDK lineup stabilizes toward 1.0.

## Installation

```bash
composer require spaceinvoices/php-sdk
```

Requires PHP 8.1+ (`ext-curl`, `ext-json`). Zero external Composer runtime dependencies — no Guzzle or PSR-18 version conflicts in Laravel, Symfony, or WooCommerce projects.

## Quickstart

```php
<?php

use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Pagination\Paginator;
use SpaceInvoices\SpaceInvoicesClient;

$client = new SpaceInvoicesClient(
    accessToken: getenv('SPACEINVOICES_API_KEY'),
    entityId: 'ent_123',
);

// List invoices
$page = $client->invoices()->list(['limit' => 20]);

// Auto-paginate safely across all pages (PHP Generator)
foreach (Paginator::listAll(fn (?string $cursor) => $client->invoices()->list([
    'limit' => 100,
    'next_cursor' => $cursor,
])) as $invoice) {
    echo $invoice['id'] . PHP_EOL;
}

// Create an invoice with an idempotency key (snake_case fields match REST API)
$invoice = $client->invoices()->create(
    [
        'is_draft' => false,
        'currency_code' => 'EUR',
        'date' => '2026-01-15',
        'items' => [
            ['name' => 'Consulting', 'quantity' => 1, 'gross_price' => 500, 'taxes' => []],
        ],
    ],
    new RequestOptions(entityId: 'ent_123', requestId: 'order_123:create-invoice'),
);

// Download PDF
$pdf = $client->invoices()->renderPdf($invoice['id']);
$pdf->save($pdf->resolveFilename('invoice.pdf'));
```

## Error Handling

```php
use SpaceInvoices\Exception\RateLimitException;
use SpaceInvoices\Exception\SpaceInvoicesException;
use SpaceInvoices\Exception\ValidationException;

try {
    $client->customers()->create(['name' => 'Acme']);
} catch (ValidationException $e) {
    var_dump($e->status, $e->errorCode, $e->getMessage(), $e->cause);
} catch (RateLimitException $e) {
    // Safe retries with Retry-After happen automatically (maxRetries: 2 by default)
} catch (SpaceInvoicesException $e) {
    var_dump($e->status, $e->body);
}
```

## Development (monorepo)

```bash
cd packages/php-sdk
bun run generate              # dump OpenAPI spec + regenerate PHP SDK
bun run test:contract-drift   # verify generated files match OpenAPI spec
composer install && composer test && composer analyse
```

## License

MIT
