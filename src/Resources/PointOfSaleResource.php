<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Point of Sale API resource (@generated). DO NOT EDIT. */
final class PointOfSaleResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List point-of-sale tables (GET /pos/tables)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listTables(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/pos/tables', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a point-of-sale table (POST /pos/tables)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function createTable(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/pos/tables', ['json' => $body, 'options' => $options]);
    }

    /**
     * Update a point-of-sale table (PATCH /pos/tables/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateTable(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/pos/tables/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete a point-of-sale table (DELETE /pos/tables/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function deleteTable(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/pos/tables/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Add items to a tab (POST /pos/tabs/{id}/items)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function appendTabItems(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/pos/tabs/{id}/items', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Reserve a tab for payment (POST /pos/tabs/{id}/claim)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function claimTab(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/pos/tabs/{id}/claim', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Release a payment claim (POST /pos/tabs/{id}/release)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function releaseTab(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/pos/tabs/{id}/release', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Close a tab against an issued invoice (POST /pos/tabs/{id}/close)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function closeTab(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/pos/tabs/{id}/close', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * List point-of-sale tabs (GET /pos/tabs)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listTabs(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/pos/tabs', ['query' => $query, 'options' => $options]);
    }

    /**
     * Open a tab (POST /pos/tabs)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function createTab(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/pos/tabs', ['json' => $body, 'options' => $options]);
    }

    /**
     * Get a tab (GET /pos/tabs/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getTab(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/pos/tabs/{id}', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Replace a tab's contents (PATCH /pos/tabs/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function updateTab(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/pos/tabs/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Cancel a tab (DELETE /pos/tabs/{id})
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function cancelTab(string $id, array $query = [], RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/pos/tabs/{id}', ['path' => ['id' => $id], 'query' => $query, 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Export daily takings (GET /pos/reports/daily/export)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportPosDailyReport(array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/pos/reports/daily/export', ['query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Export monthly takings (GET /pos/reports/monthly/export)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function exportPosMonthlyReport(array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/pos/reports/monthly/export', ['query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Daily takings (GET /pos/reports/daily)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function dailyReport(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/pos/reports/daily', ['query' => $query, 'options' => $options]);
    }

    /**
     * Monthly takings (GET /pos/reports/monthly)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getPosMonthlyReport(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/pos/reports/monthly', ['query' => $query, 'options' => $options]);
    }

    /**
     * List staff who can operate this point of sale (GET /pos/operators)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listOperators(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/pos/operators', ['options' => $options]);
    }

    /**
     * Enrol a staff member on a shared till (POST /pos/operators/enrol)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function enrolPosOperator(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/pos/operators/enrol', ['json' => $body, 'options' => $options]);
    }

    /**
     * Switch the acting operator (POST /pos/operators/switch)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function switchOperator(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/pos/operators/switch', ['json' => $body, 'options' => $options]);
    }

    /**
     * Set an operator PIN (PUT /pos/operators/{user_id}/pin)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function setOperatorPin(string $userId, array $body, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('PUT', '/pos/operators/{user_id}/pin', ['path' => ['user_id' => $userId], 'json' => $body, 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Remove an operator PIN (DELETE /pos/operators/{user_id}/pin)
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function clearPosPin(string $userId, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/pos/operators/{user_id}/pin', ['path' => ['user_id' => $userId], 'expected' => 'void', 'options' => $options]);
    }

}
