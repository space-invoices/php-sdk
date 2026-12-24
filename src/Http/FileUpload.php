<?php

declare(strict_types=1);

namespace SpaceInvoices\Http;

use InvalidArgumentException;

final class FileUpload
{
    public function __construct(
        public readonly string $filename,
        public readonly ?string $path = null,
        public readonly ?string $contents = null,
        public readonly string $mimeType = 'application/octet-stream',
    ) {
        if ($path === null && $contents === null) {
            throw new InvalidArgumentException('FileUpload requires either a file path or raw contents.');
        }
    }

    public static function fromPath(string $path, ?string $filename = null, string $mimeType = 'application/octet-stream'): self
    {
        return new self(
            filename: $filename ?? basename($path),
            path: $path,
            mimeType: $mimeType,
        );
    }

    public static function fromContents(string $contents, string $filename, string $mimeType = 'application/octet-stream'): self
    {
        return new self(
            filename: $filename,
            contents: $contents,
            mimeType: $mimeType,
        );
    }

    public static function normalize(self|string $input): self
    {
        return $input instanceof self ? $input : self::fromPath($input);
    }
}
