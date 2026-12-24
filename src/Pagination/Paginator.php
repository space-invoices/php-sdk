<?php

declare(strict_types=1);

namespace SpaceInvoices\Pagination;

use Generator;
use SpaceInvoices\Exception\PaginationException;

final class Paginator
{
    public const MAX_PAGES = 1000;

    /**
     * Walk every page of a cursor-paginated Space Invoices list endpoint safely.
     *
     * @param callable(?string): mixed $fetchPage Receives the next cursor (or null on page 1).
     * @return Generator<int, mixed, mixed, void>
     */
    public static function listAll(
        callable $fetchPage,
        ?string $initialCursor = null,
        int $maxPages = self::MAX_PAGES,
        string $label = 'listAll()',
    ): Generator {
        $cursor = $initialCursor;
        $pageCount = 0;

        while (true) {
            if ($pageCount >= $maxPages) {
                throw new PaginationException(
                    "{$label} exceeded the safety limit of {$maxPages} pages without reaching the end of the result set."
                );
            }
            $pageCount++;
            $sentCursor = $cursor;
            $page = $fetchPage($sentCursor);

            if (!is_array($page) || !isset($page['data']) || !is_array($page['data']) || !isset($page['pagination']) || !is_array($page['pagination'])) {
                throw new PaginationException(
                    "{$label} cannot paginate this endpoint: response does not match expected {data: [...], pagination: {next_cursor}} envelope."
                );
            }

            foreach ($page['data'] as $item) {
                yield $item;
            }

            $nextCursor = $page['pagination']['next_cursor'] ?? null;
            if ($nextCursor === null || $nextCursor === '') {
                return;
            }
            if (!is_string($nextCursor)) {
                throw new PaginationException("{$label} received a non-string next_cursor.");
            }
            if ($nextCursor === $sentCursor) {
                throw new PaginationException(
                    "{$label} received the same cursor it just sent ({$sentCursor}) after {$pageCount} page(s)."
                );
            }
            $cursor = $nextCursor;
        }
    }
}
