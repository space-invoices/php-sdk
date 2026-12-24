<?php

declare(strict_types=1);

namespace SpaceInvoices\Http;

use RuntimeException;

final class BinaryResponse
{
    /**
     * @param array<string, string> $headers
     */
    public function __construct(
        public readonly string $content,
        public readonly ?string $filename,
        public readonly ?string $contentType,
        public readonly int $statusCode,
        public readonly array $headers,
    ) {}

    public function text(): string
    {
        return $this->content;
    }

    public function resolveFilename(string $fallback): string
    {
        return ($this->filename !== null && $this->filename !== '') ? $this->filename : $fallback;
    }

    public function save(string $path): void
    {
        if (file_put_contents($path, $this->content) === false) {
            throw new RuntimeException("Failed to write binary response to {$path}");
        }
    }

    public static function parseContentDispositionFilename(?string $header): ?string
    {
        if ($header === null || $header === '') {
            return null;
        }
        if (preg_match('/(?:^|;)\s*filename\*=([^;]+)/i', $header, $m) === 1) {
            $raw = trim(trim($m[1]), '"');
            $parts = explode("'", $raw);
            $encoded = count($parts) >= 3 ? implode("'", array_slice($parts, 2)) : $raw;
            $decoded = trim(rawurldecode($encoded));
            if ($decoded !== '') {
                return $decoded;
            }
        }
        if (preg_match('/(?:^|;)\s*filename=(?:"([^"]+)"|([^;]+))/i', $header, $m) === 1) {
            $parsed = trim($m[1] !== '' ? $m[1] : $m[2]);
            if ($parsed !== '') {
                return $parsed;
            }
        }
        return null;
    }
}
