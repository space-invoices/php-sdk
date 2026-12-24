<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\BinaryResponse;
use SpaceInvoices\Http\FileUpload;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Items API resource (@generated). DO NOT EDIT. */
final class ItemsResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * List all items (GET /items)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function list(array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/items', ['query' => $query, 'options' => $options]);
    }

    /**
     * Create a new item (POST /items)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function create(array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/items', ['json' => $body, 'options' => $options]);
    }

    /**
     * List item categories in use (GET /items/categories)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function categories(RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/items/categories', ['options' => $options]);
    }

    /**
     * Download an items import template (GET /items/import/template)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return BinaryResponse
     */
    public function getItemsImportTemplate(array $query = [], RequestOptions|array|null $options = null): BinaryResponse
    {
        return $this->transport->request('GET', '/items/import/template', ['query' => $query, 'expected' => 'binary', 'options' => $options]);
    }

    /**
     * Preview an items import (POST /items/import/preview)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function preview(FileUpload|string $file, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/items/import/preview', ['files' => ['file' => $file], 'options' => $options]);
    }

    /**
     * Import items from a file (POST /items/import)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function importItems(FileUpload|string $file, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/items/import', ['files' => ['file' => $file], 'options' => $options]);
    }

    /**
     * Update an item (PATCH /items/{id})
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function update(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PATCH', '/items/{id}', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete an item (DELETE /items/{id})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function delete(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/items/{id}', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Restore a deleted item (POST /items/{id}/restore)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function restoreItem(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/items/{id}/restore', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Permanently delete an item (DELETE /items/{id}/permanent)
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function permanentDeleteItem(string $id, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/items/{id}/permanent', ['path' => ['id' => $id], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Get item inventory (GET /items/{id}/inventory)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getItemInventory(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/items/{id}/inventory', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * List item inventory movements (GET /items/{id}/inventory/movements)
     * @param array<string, mixed> $query
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function getItemInventoryMovements(string $id, array $query = [], RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/items/{id}/inventory/movements', ['path' => ['id' => $id], 'query' => $query, 'options' => $options]);
    }

    /**
     * Create an inventory movement (POST /items/{id}/inventory/movements)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function createItemInventoryMovement(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/items/{id}/inventory/movements', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

    /**
     * Delete an inventory movement (DELETE /items/{id}/inventory/movements/{movementId})
     * @param RequestOptions|array<string, mixed>|null $options
     */
    public function deleteItemInventoryMovement(string $id, string $movementId, RequestOptions|array|null $options = null): void
    {
        $this->transport->request('DELETE', '/items/{id}/inventory/movements/{movementId}', ['path' => ['id' => $id, 'movementId' => $movementId], 'expected' => 'void', 'options' => $options]);
    }

    /**
     * Get item components (GET /items/{id}/components)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function listItemComponents(string $id, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('GET', '/items/{id}/components', ['path' => ['id' => $id], 'options' => $options]);
    }

    /**
     * Set item components (PUT /items/{id}/components)
     * @param array<string, mixed> $body
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function setItemComponents(string $id, array $body, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('PUT', '/items/{id}/components', ['path' => ['id' => $id], 'json' => $body, 'options' => $options]);
    }

}
