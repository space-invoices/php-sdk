<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Accounting API resource (@generated). DO NOT EDIT. */
final class AccountingResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List employees (GET /employees)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listEmployees(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/employees', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create an employee (POST /employees)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function registerEmployee(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/employees', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get an employee (GET /employees/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getEmployee(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/employees/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Update an employee (PATCH /employees/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function modifyEmployee(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/employees/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete (soft) an employee (DELETE /employees/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function archiveEmployee(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/employees/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Get an employee's attendance calendar for a month (GET /employees/{id}/attendance)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getEmployeeAttendance(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/employees/{id}/attendance', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Replace an employee's stored attendance days for a month (PUT /employees/{id}/attendance)
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function replaceEmployeeAttendance(string $id, array $body, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/employees/{id}/attendance', ['path' => ['id' => $id], 'query' => $query, 'json' => $body, 'options' => $options]);
    }

    /**
     * List an employee's dated compensation records (GET /employees/{id}/compensation)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listEmployeeCompensation(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/employees/{id}/compensation', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Add a dated compensation record (POST /employees/{id}/compensation)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function registerEmployeeCompensation(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/employees/{id}/compensation', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Update a dated compensation record (PATCH /employees/{id}/compensation/{compensation_id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function modifyEmployeeCompensation(string $id, string $compensationId, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/employees/{id}/compensation/{compensation_id}', ['path' => ['id' => $id, 'compensation_id' => $compensationId], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete a dated compensation record (DELETE /employees/{id}/compensation/{compensation_id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function removeEmployeeCompensation(string $id, string $compensationId, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/employees/{id}/compensation/{compensation_id}', ['path' => ['id' => $id, 'compensation_id' => $compensationId], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * List fixed assets (GET /fixed-assets)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listFixedAssets(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fixed-assets', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a fixed asset (POST /fixed-assets)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function registerFixedAsset(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fixed-assets', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get the fixed-asset register for a year (GET /fixed-assets/register)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getFixedAssetRegister(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fixed-assets/register', ['query' => $query, 'options' => $options]);
    }

    /**
     * Export the fixed-asset register for a year (GET /fixed-assets/register/export)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportFixedAssetRegister(array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/fixed-assets/register/export', ['query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Get a fixed asset (GET /fixed-assets/{id})
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getFixedAsset(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fixed-assets/{id}', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Update a fixed asset (PATCH /fixed-assets/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function modifyFixedAsset(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/fixed-assets/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete (soft) a fixed asset (DELETE /fixed-assets/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function archiveFixedAsset(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/fixed-assets/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Dispose of a fixed asset (POST /fixed-assets/{id}/dispose)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function disposeFixedAsset(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fixed-assets/{id}/dispose', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Undo the disposal of a fixed asset (POST /fixed-assets/{id}/undo-disposal)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function undoFixedAssetDisposal(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/fixed-assets/{id}/undo-disposal', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get the depreciation schedule of a fixed asset (GET /fixed-assets/{id}/schedule)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getFixedAssetSchedule(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/fixed-assets/{id}/schedule', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Get resolved payroll parameters effective on a date (GET /payroll/parameters)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function resolvePayrollParameters(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/payroll/parameters', ['query' => $query, 'options' => $options]);
    }

    /**
     * Get the full effective-dated history for a payroll parameter key (GET /payroll/parameters/history)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getPayrollParameterHistory(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/payroll/parameters/history', ['query' => $query, 'options' => $options]);
    }

    /**
     * Set an entity-specific override for a payroll parameter (PUT /payroll/parameters/{key})
     * @param array<string, mixed> $body
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function setPayrollParameterOverride(string $key, array $body, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/payroll/parameters/{key}', ['path' => ['key' => $key], 'query' => $query, 'json' => $body, 'options' => $options]);
    }

    /**
     * List payroll runs, newest period first (GET /payroll/runs)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listPayrollRuns(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/payroll/runs', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a draft Slovenian payroll run for a month (POST /payroll/runs)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function draftPayrollRun(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/payroll/runs', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get a payroll run with its items (GET /payroll/runs/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getPayrollRun(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/payroll/runs/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Delete (soft) a draft payroll run (DELETE /payroll/runs/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function discardPayrollRun(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/payroll/runs/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Recompute a draft payroll run (POST /payroll/runs/{id}/recompute)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function recomputePayrollRun(string $id, ?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/payroll/runs/{id}/recompute', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Approve a draft payroll run (accounting access) (POST /payroll/runs/{id}/approve)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function approvePayrollRun(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/payroll/runs/{id}/approve', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Reopen an approved payroll run back to draft (accounting access) (POST /payroll/runs/{id}/reopen)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function reopenPayrollRun(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/payroll/runs/{id}/reopen', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Record an approved payroll run as paid (accounting access) (POST /payroll/runs/{id}/mark-paid)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function markPayrollRunPaid(string $id, ?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/payroll/runs/{id}/mark-paid', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Export a payroll run as eDavki REK-O XML (accounting access) (GET /payroll/runs/{id}/export)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportPayrollRun(string $id, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/payroll/runs/{id}/export', ['path' => ['id' => $id], 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Preview DDV-O box totals for a period (GET /vat-returns/preview)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function preview(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/vat-returns/preview', ['query' => $query, 'options' => $options]);
    }

    /**
     * List VAT return filing records, newest period first (GET /vat-returns)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listVatReturns(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/vat-returns', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a draft VAT return filing record for a period (POST /vat-returns)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function draftVatReturn(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/vat-returns', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get a VAT return filing record (GET /vat-returns/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getVatReturn(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/vat-returns/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Change the refund request or opening credit of a draft VAT return (PATCH /vat-returns/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/vat-returns/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Recompute a draft VAT return's DDV-O box snapshot (POST /vat-returns/{id}/recompute)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function recomputeVatReturn(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/vat-returns/{id}/recompute', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Approve a draft VAT return (accounting access) (POST /vat-returns/{id}/approve)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function approveVatReturn(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/vat-returns/{id}/approve', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Record a VAT return as submitted to eDavki (accounting access) (POST /vat-returns/{id}/submit)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function submitVatReturn(string $id, ?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/vat-returns/{id}/submit', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Reopen an approved VAT return back to draft (accounting access) (POST /vat-returns/{id}/reopen)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function reopenVatReturn(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/vat-returns/{id}/reopen', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Export a VAT return filing as eDavki XML (DDV-O or RP-O) (GET /vat-returns/{id}/export)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportVatReturn(string $id, array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/vat-returns/{id}/export', ['path' => ['id' => $id], 'query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * List the RP-Os recorded as filed outside the application (GET /vat-returns/recapitulative-statements/filed)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listFiledRecapitulativeStatements(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/vat-returns/recapitulative-statements/filed', ['query' => $query, 'options' => $options]);
    }

    /**
     * Record an RP-O that was filed outside the application (accounting access) (POST /vat-returns/recapitulative-statements/filed)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function recordFiledRecapitulativeStatement(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/vat-returns/recapitulative-statements/filed', ['json' => $body, 'options' => $options]);
    }

    /**
     * Delete a recorded RP-O (accounting access) (DELETE /vat-returns/recapitulative-statements/filed/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function removeFiledRecapitulativeStatement(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/vat-returns/recapitulative-statements/filed/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * List filing-calendar obligations for a date range, with computed status (GET /filings)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listFilings(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/filings', ['query' => $query, 'options' => $options]);
    }

    /**
     * Mark a filing obligation as done (POST /filings/{id}/complete)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function completeFiling(string $id, ?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/filings/{id}/complete', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Reopen a done or dismissed filing obligation back to upcoming (POST /filings/{id}/reopen)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function reopenFiling(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/filings/{id}/reopen', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Dismiss a filing obligation that does not apply this period (POST /filings/{id}/dismiss)
     * @param array<string, mixed>|null $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function dismissFiling(string $id, ?array $body = null, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/filings/{id}/dismiss', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * List filing-calendar obligations across the account's entities (GET /accounting/filings-calendar)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listAccountFilingsCalendar(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/accounting/filings-calendar', ['query' => $query, 'options' => $options]);
    }

    /**
     * List the US chart of accounts (GET /ledger/accounts)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listLedgerAccounts(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/ledger/accounts', ['options' => $options]);
    }

    /**
     * Trial balance for a period within one calendar year (GET /ledger/trial-balance)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getTrialBalance(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/ledger/trial-balance', ['query' => $query, 'options' => $options]);
    }

    /**
     * Profit and loss for a period within one calendar year (GET /ledger/profit-and-loss)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getProfitAndLossReport(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/ledger/profit-and-loss', ['query' => $query, 'options' => $options]);
    }

    /**
     * Balance sheet as of a date (GET /ledger/balance-sheet)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getBalanceSheet(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/ledger/balance-sheet', ['query' => $query, 'options' => $options]);
    }

    /**
     * General-ledger detail (GET /ledger/entries)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listLedgerEntries(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/ledger/entries', ['query' => $query, 'options' => $options]);
    }

    /**
     * Monthly bank reconciliation status of a cash account (GET /ledger/reconciliations)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listBankReconciliations(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/ledger/reconciliations', ['query' => $query, 'options' => $options]);
    }

    /**
     * Mark a month of a cash account as reconciled (PUT /ledger/reconciliations/{account_code}/{period_end})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function markBankReconciled(string|int $accountCode, string $periodEnd, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/ledger/reconciliations/{account_code}/{period_end}', ['path' => ['account_code' => $accountCode, 'period_end' => $periodEnd], 'json' => $body, 'options' => $options]);
    }

    /**
     * Reopen a reconciled month (DELETE /ledger/reconciliations/{account_code}/{period_end})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function reopenBankReconciliation(string|int $accountCode, string $periodEnd, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/ledger/reconciliations/{account_code}/{period_end}', ['path' => ['account_code' => $accountCode, 'period_end' => $periodEnd], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * List manual journal entries in a date range (GET /journal-entries)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listJournalEntries(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/journal-entries', ['query' => $query, 'options' => $options]);
    }

    /**
     * Record a journal entry (POST /journal-entries)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function recordJournalEntry(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/journal-entries', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get a journal entry (GET /journal-entries/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getJournalEntry(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/journal-entries/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Revise a journal entry (PATCH /journal-entries/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function reviseJournalEntry(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/journal-entries/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete (soft) a journal entry (DELETE /journal-entries/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function archiveJournalEntry(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/journal-entries/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * List vendor tax profiles (GET /vendor-tax-profiles)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listVendorTaxProfiles(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/vendor-tax-profiles', ['options' => $options]);
    }

    /**
     * Set a vendor tax profile (PUT /vendor-tax-profiles/{contact_id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function setVendorTaxProfile(string $contactId, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/vendor-tax-profiles/{contact_id}', ['path' => ['contact_id' => $contactId], 'json' => $body, 'options' => $options]);
    }

    /**
     * US tax-year worksheet (Form 1120, Schedules L/M-1/M-2, Form 5472, Delaware, 1099-NEC) (GET /us-tax-years/{year})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getUsTaxYearWorksheet(int $year, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/us-tax-years/{year}', ['path' => ['year' => $year], 'options' => $options]);
    }

    /**
     * Export the US tax-year worksheet to Excel (GET /us-tax-years/{year}/export)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportUsTaxYearWorksheet(int $year, RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/us-tax-years/{year}/export', ['path' => ['year' => $year], 'expected' => 'binary', 'options' => $options]);
    }

}
