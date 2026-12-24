<?php

declare(strict_types=1);

namespace SpaceInvoices\Resources;

use SpaceInvoices\Http\FileUpload;
use SpaceInvoices\Http\RequestOptions;
use SpaceInvoices\Http\Transport;

/** Auto-generated Upload API resource (@generated). DO NOT EDIT. */
final class UploadResource
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Upload an entity logo (POST /upload/image)
     * @param RequestOptions|array<string, mixed>|null $options
     * @return array<string, mixed>
     */
    public function uploadImage(FileUpload|string $file, RequestOptions|array|null $options = null): array
    {
        return $this->transport->request('POST', '/upload/image', ['files' => ['file' => $file], 'options' => $options]);
    }

}
