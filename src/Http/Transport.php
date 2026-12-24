<?php

declare(strict_types=1);

namespace SpaceInvoices\Http;

use JsonException;
use RuntimeException;
use stdClass;
use SpaceInvoices\Exception\ResponseDecodingException;
use SpaceInvoices\Exception\SpaceInvoicesException;

final class Transport
{
    /** @var list<string> */
    private const BINARY_MARKERS = [
        'application/pdf',
        'application/xml',
        'text/xml',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'text/csv',
        'application/octet-stream',
        'application/zip',
        'application/x-zip-compressed',
    ];

    public function __construct(
        private readonly ClientConfig $config,
        private readonly TransportInterface $httpTransport,
    ) {}

    /**
     * @param array{
     *   path?: array<string, mixed>,
     *   query?: array<string, mixed>,
     *   json?: array<mixed>|object|null,
     *   json_shape?: 'object'|'array',
     *   files?: array<string, FileUpload|string|null>,
     *   form?: array<string, mixed>,
     *   expected?: string,
     *   options?: RequestOptions|array<string, mixed>|null
     * } $params
     */
    public function request(string $method, string $pathTemplate, array $params = []): mixed
    {
        $options = RequestOptions::normalize($params['options'] ?? null);
        $path = $this->encodePath($pathTemplate, $params['path'] ?? []);
        $queryStr = $this->buildQueryString($params['query'] ?? []);
        $url = $this->config->baseUrl . $path . ($queryStr !== '' ? '?' . $queryStr : '');

        $files = $this->normalizeFiles($params['files'] ?? []);
        $formData = $this->serializeFormData($params['form'] ?? []);
        $jsonBody = $params['json'] ?? null;
        $rawBody = null;
        if ($files === null && $jsonBody !== null) {
            $jsonShape = $params['json_shape'] ?? 'object';
            $payload = ($jsonBody === [] && $jsonShape !== 'array') ? new stdClass() : $jsonBody;
            $rawBody = json_encode($payload, JSON_THROW_ON_ERROR);
        }

        $headers = $this->buildHeaders($options, $rawBody !== null, $files !== null);
        $timeout = $options->timeout ?? $this->config->timeout;
        $effectiveRequestId = $this->effectiveRequestId($headers);
        $allowRetry = $this->config->maxRetries > 0 && $files === null && RetryPolicy::canRetry($method, $effectiveRequestId);
        $maxAttempts = $allowRetry ? ($this->config->maxRetries + 1) : 1;

        $response = null;
        for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
            try {
                $response = $this->httpTransport->send($method, $url, $headers, $rawBody, $files, $formData, $timeout);
            } catch (RuntimeException $err) {
                if ($attempt + 1 >= $maxAttempts) {
                    throw $err;
                }
                $this->sleepSeconds(RetryPolicy::computeBackoffSeconds($attempt));
                continue;
            }

            if (RetryPolicy::isRetryableStatus($response->statusCode) && $attempt + 1 < $maxAttempts) {
                $retryAfter = RetryPolicy::parseRetryAfter($response->header('retry-after'));
                $this->sleepSeconds(RetryPolicy::computeBackoffSeconds($attempt, $retryAfter));
                continue;
            }
            break;
        }

        assert($response !== null);
        if ($response->statusCode === 401 && is_callable($this->config->onUnauthorized)) {
            ($this->config->onUnauthorized)($response->statusCode, $response->headers, $response->body);
        }

        if ($response->statusCode >= 400) {
            throw SpaceInvoicesException::fromResponse($response->statusCode, $response->headers, $response->body);
        }

        return $this->decodeSuccess($response, $params['expected'] ?? 'json');
    }

    /**
     * @param array<string, mixed> $pathParams
     */
    private function encodePath(string $template, array $pathParams): string
    {
        $path = $template;
        foreach ($pathParams as $key => $value) {
            $path = str_replace('{' . $key . '}', rawurlencode((string) $value), $path);
        }
        return $path;
    }

    /**
     * @param array<string, mixed> $query
     */
    private function buildQueryString(array $query): string
    {
        $parts = [];
        foreach ($query as $key => $value) {
            if ($value === null) {
                continue;
            }
            if (is_array($value)) {
                foreach ($value as $entry) {
                    if ($entry === null) {
                        continue;
                    }
                    $parts[] = rawurlencode((string) $key) . '=' . rawurlencode($this->stringifyScalar($entry));
                }
            } else {
                $parts[] = rawurlencode((string) $key) . '=' . rawurlencode($this->stringifyScalar($value));
            }
        }
        return implode('&', $parts);
    }

    private function stringifyScalar(mixed $value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        return (string) $value;
    }

    /**
     * @param array<string, FileUpload|string|null> $files
     * @return array<string, FileUpload>|null
     */
    private function normalizeFiles(array $files): ?array
    {
        $result = [];
        foreach ($files as $field => $value) {
            if ($value !== null) {
                $result[$field] = FileUpload::normalize($value);
            }
        }
        return $result === [] ? null : $result;
    }

    /**
     * @param array<string, mixed> $form
     * @return array<string, string>|null
     */
    private function serializeFormData(array $form): ?array
    {
        $result = [];
        foreach ($form as $key => $value) {
            if ($value !== null) {
                $result[$key] = $this->stringifyScalar($value);
            }
        }
        return $result === [] ? null : $result;
    }

    /**
     * @return array<string, string>
     */
    private function buildHeaders(RequestOptions $options, bool $hasJsonBody, bool $hasFiles): array
    {
        $headers = $options->extraHeaders;
        $lower = [];
        foreach ($headers as $k => $_) {
            $lower[strtolower($k)] = $k;
        }

        if ($this->config->clientName !== null && !isset($lower[ClientConfig::CLIENT_HEADER_NAME])) {
            $headers[ClientConfig::CLIENT_HEADER_NAME] = $this->config->clientName;
            $lower[ClientConfig::CLIENT_HEADER_NAME] = ClientConfig::CLIENT_HEADER_NAME;
        }

        if (!isset($lower['user-agent'])) {
            $headers['User-Agent'] = ClientConfig::DEFAULT_USER_AGENT;
            $lower['user-agent'] = 'User-Agent';
        }

        $token = $this->config->resolveToken();
        if ($token !== '' && !isset($lower['authorization'])) {
            $headers['Authorization'] = 'Bearer ' . $token;
            $lower['authorization'] = 'Authorization';
        }

        $entityId = $options->entityId ?? $this->config->entityId;
        if ($entityId !== null && $entityId !== '' && !isset($lower['x-entity-id'])) {
            $headers['x-entity-id'] = $entityId;
            $lower['x-entity-id'] = 'x-entity-id';
        }

        $accountId = $options->accountId ?? $this->config->accountId;
        if ($accountId !== null && $accountId !== '' && !isset($lower['x-account-id'])) {
            $headers['x-account-id'] = $accountId;
            $lower['x-account-id'] = 'x-account-id';
        }

        if ($options->requestId !== null && $options->requestId !== '' && !isset($lower['x-request-id'])) {
            $headers['X-Request-Id'] = $options->requestId;
            $lower['x-request-id'] = 'X-Request-Id';
        }

        if ($hasJsonBody && !$hasFiles) {
            if (!isset($lower['content-type'])) {
                $headers['Content-Type'] = 'application/json';
            }
        } elseif (!$hasFiles && isset($lower['content-type'])) {
            unset($headers[$lower['content-type']]);
        }

        return $headers;
    }

    /**
     * @param array<string, string> $headers
     */
    private function effectiveRequestId(array $headers): ?string
    {
        foreach ($headers as $name => $value) {
            if (strtolower($name) === 'x-request-id') {
                $trimmed = trim($value);
                return $trimmed !== '' ? $trimmed : null;
            }
        }
        return null;
    }

    private function decodeSuccess(HttpResponse $response, string $expectedKind): mixed
    {
        $contentType = $response->header('content-type');
        $contentDisposition = $response->header('content-disposition');
        $contentLength = $response->header('content-length');
        $lowerCt = strtolower($contentType ?? '');

        if ($response->statusCode === 204) {
            return null;
        }

        if ($expectedKind === 'binary') {
            return new BinaryResponse(
                $response->body,
                BinaryResponse::parseContentDispositionFilename($contentDisposition),
                $contentType,
                $response->statusCode,
                $response->headers,
            );
        }

        if ($expectedKind === 'text') {
            return $response->body;
        }

        if ($expectedKind === 'void') {
            return null;
        }

        if ($expectedKind === 'any') {
            if ($response->body === '' || $contentLength === '0') {
                return null;
            }
            if ($this->isBinaryContentType($lowerCt)) {
                return new BinaryResponse(
                    $response->body,
                    BinaryResponse::parseContentDispositionFilename($contentDisposition),
                    $contentType,
                    $response->statusCode,
                    $response->headers,
                );
            }
            if (str_contains($lowerCt, 'text/html') || str_contains($lowerCt, 'text/plain')) {
                return $response->body;
            }
            if (str_contains($lowerCt, 'json')) {
                return $this->decodeJson($response);
            }
            try {
                return json_decode($response->body, true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                return $response->body;
            }
        }

        // expectedKind === 'json'
        if ($response->body === '' || $contentLength === '0') {
            throw new ResponseDecodingException(
                $response->statusCode,
                null,
                null,
                "Expected JSON response body for HTTP {$response->statusCode}, got empty body.",
                null,
                $response->headers,
            );
        }

        if ($this->isBinaryContentType($lowerCt)) {
            return new BinaryResponse(
                $response->body,
                BinaryResponse::parseContentDispositionFilename($contentDisposition),
                $contentType,
                $response->statusCode,
                $response->headers,
            );
        }

        if (str_contains($lowerCt, 'text/html') || str_contains($lowerCt, 'text/plain')) {
            return $response->body;
        }

        return $this->decodeJson($response);
    }

    private function decodeJson(HttpResponse $response): mixed
    {
        try {
            return json_decode($response->body, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $err) {
            throw new ResponseDecodingException(
                $response->statusCode,
                $response->body,
                null,
                "Failed to decode JSON response for HTTP {$response->statusCode}: {$err->getMessage()}",
                null,
                $response->headers,
                $err,
            );
        }
    }

    private function isBinaryContentType(string $lowerContentType): bool
    {
        if ($lowerContentType === '') {
            return false;
        }
        if (str_starts_with($lowerContentType, 'image/')) {
            return true;
        }
        foreach (self::BINARY_MARKERS as $marker) {
            if (str_contains($lowerContentType, $marker)) {
                return true;
            }
        }
        return false;
    }

    private function sleepSeconds(float $seconds): void
    {
        if ($seconds > 0.0) {
            usleep((int) round($seconds * 1_000_000));
        }
    }
}
