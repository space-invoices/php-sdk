<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\FileUpload;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Payments API resource (@generated). DO NOT EDIT. */
final class PaymentsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List all payments (GET /payments)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/payments', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new payment (POST /payments)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/payments', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get payment by ID (GET /payments/{id})
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function get(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/payments/{id}', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Update a payment (PATCH /payments/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/payments/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete a payment (DELETE /payments/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/payments/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Restore a deleted payment (POST /payments/{id}/restore)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function restorePayment(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/payments/{id}/restore', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Permanently delete a payment (DELETE /payments/{id}/permanent)
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function permanentDeletePayment(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/payments/{id}/permanent', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * List bank statement imports (GET /bank-imports)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listBankImports(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/bank-imports', ['query' => $query, 'options' => $options]);
    }

    /**
     * Upload a bank statement file (POST /bank-imports)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function importBankStatement(FileUpload|string $file, mixed $sourceFormat = null, string|null $columnMapping = null, mixed $ledgerAccountCode = null, string|null $accountIban = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/bank-imports', ['files' => ['file' => $file], 'form' => ['source_format' => $sourceFormat, 'column_mapping' => $columnMapping, 'ledger_account_code' => $ledgerAccountCode, 'account_iban' => $accountIban], 'options' => $options]);
    }

    /**
     * Get a bank statement import by ID (GET /bank-imports/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getBankImport(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/bank-imports/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get match-status counts for a bank statement import (GET /bank-imports/{id}/summary)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getBankImportSummary(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/bank-imports/{id}/summary', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Re-run matching for a bank statement import (POST /bank-imports/{id}/match)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function rematchBankImport(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/bank-imports/{id}/match', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * List bank transactions (GET /bank-transactions)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listBankTransactions(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/bank-transactions', ['query' => $query, 'options' => $options]);
    }

    /**
     * Get a bank transaction by ID (GET /bank-transactions/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getBankTransaction(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/bank-transactions/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Link a bank transaction to an invoice or expense (POST /bank-transactions/{id}/link)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function linkBankTransaction(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/bank-transactions/{id}/link', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Confirm a bank transaction as a bank fee (POST /bank-transactions/{id}/confirm-fee)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function confirmBankTransactionFee(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/bank-transactions/{id}/confirm-fee', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Categorize a bank transaction to a ledger account (POST /bank-transactions/{id}/categorize)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function categorizeBankTransaction(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/bank-transactions/{id}/categorize', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Categorize bank transactions with their remembered category (POST /bank-transactions/apply-category-suggestions)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function applyBankTransactionCategorySuggestions(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/bank-transactions/apply-category-suggestions', ['json' => $body, 'options' => $options]);
    }

    /**
     * Ignore a bank transaction (POST /bank-transactions/{id}/ignore)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function ignoreBankTransaction(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/bank-transactions/{id}/ignore', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Undo a link, auto-match, confirmed fee, or ledger categorization (POST /bank-transactions/{id}/unlink)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function unlinkBankTransaction(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/bank-transactions/{id}/unlink', ['path' => ['id' => $id], 'options' => $options]);
    }

}
