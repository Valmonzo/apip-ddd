<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\InMemory;

use App\Shared\Domain\Repository\PaginatorInterface;
use Webmozart\Assert\Assert;

/**
 * @template T of object
 *
 * @implements PaginatorInterface<T>
 */
final readonly class InMemoryPaginator implements PaginatorInterface
{
    private int $offset;
    private int $limit;
    private int $lastPage;

    /**
     * @param \Traversable<T> $items
     */
    public function __construct(
        private \Traversable $items,
        private int $totalItems,
        private int $currentPage,
        private int $itemsPerPage,
    ) {
        Assert::greaterThanEq($totalItems, 0);
        Assert::positiveInteger($currentPage);
        Assert::positiveInteger($itemsPerPage);

        $this->offset = ($currentPage - 1) * $itemsPerPage;
        $this->limit = $itemsPerPage;
        $this->lastPage = (int) max(1, ceil($totalItems / $itemsPerPage));
    }

    #[\Override]
    public function getItemsPerPage(): int
    {
        return $this->itemsPerPage;
    }

    #[\Override]
    public function getCurrentPage(): int
    {
        return $this->currentPage;
    }

    #[\Override]
    public function getLastPage(): int
    {
        return $this->lastPage;
    }

    #[\Override]
    public function getTotalItems(): int
    {
        return $this->totalItems;
    }

    #[\Override]
    public function count(): int
    {
        return iterator_count($this->getIterator());
    }

    #[\Override]
    public function getIterator(): \Traversable
    {
        if ($this->currentPage > $this->lastPage) {
            return new \EmptyIterator();
        }

        return new \LimitIterator(new \IteratorIterator($this->items), $this->offset, $this->limit);
    }
}
