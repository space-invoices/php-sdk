<?php

declare(strict_types=1);

namespace SpaceInvoices\Http;

use CURLFile;
use CURLStringFile;
use RuntimeException;

final class CurlTransport implements TransportInterface
{
    public function send(
        string $method,
        string $url,
        array $headers,
        ?string $rawBody,
        ?array $files,
        ?array $formData,
        float $timeout,
    ): HttpResponse {
        $ch = curl_init($url);
        if ($ch === false) {
            throw new RuntimeException('Failed to initialize cURL handle.');
        }

        $responseHeaders = [];
        $headerLines = [];
        foreach ($headers as $key => $value) {
            $headerLines[] = "{$key}: {$value}";
        }

        $options = [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headerLines,
            CURLOPT_TIMEOUT_MS => max(1, (int) round($timeout * 1000)),
            CURLOPT_HEADERFUNCTION => static function ($curl, string $line) use (&$responseHeaders): int {
                $len = strlen($line);
                $parts = explode(':', $line, 2);
                if (count($parts) === 2) {
                    $responseHeaders[strtolower(trim($parts[0]))] = trim($parts[1]);
                }
                return $len;
            },
        ];

        if ($files !== null && $files !== []) {
            $postFields = $formData ?? [];
            foreach ($files as $field => $upload) {
                if ($upload->path !== null) {
                    $postFields[$field] = new CURLFile($upload->path, $upload->mimeType, $upload->filename);
                } else {
                    $postFields[$field] = new CURLStringFile((string) $upload->contents, $upload->filename, $upload->mimeType);
                }
            }
            $options[CURLOPT_POSTFIELDS] = $postFields;
        } elseif ($rawBody !== null) {
            $options[CURLOPT_POSTFIELDS] = $rawBody;
        }

        curl_setopt_array($ch, $options);
        $result = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        $errno = curl_errno($ch);
        curl_close($ch);

        if ($result === false) {
            throw new RuntimeException("HTTP transport error ({$errno}): {$error}", $errno);
        }

        return new HttpResponse($status, $responseHeaders, is_string($result) ? $result : '');
    }
}
