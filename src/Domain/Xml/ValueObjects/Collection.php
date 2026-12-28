<?php

declare(strict_types=1);

namespace BradiApi\Domain\Xml\ValueObjects;

use InvalidArgumentException;

class Collection
{
    /** @var array<string,array<Element|Attribute>> */
    private array $records = [];

    public function __construct(public readonly string $name, public readonly string $dataType, array $items = [])
    {
        if ($this->dataType !== Element::class && $this->dataType !== Attribute::class) {
            throw new InvalidArgumentException('Data type must be either Element::class or Attribute::class. ' . $this->dataType . ' given.');
        }

        foreach ($items as $item) {
            if (get_class($item) !== $this->dataType) {
                throw new InvalidArgumentException('All initial items must be of type ' . $this->dataType);
            }

            $this->add($item);
        }
    }

    public function add(Element|Attribute $item): void
    {
        if (get_class($item) !== $this->dataType) {
            throw new InvalidArgumentException('Item must be of type ' . $this->dataType);
        }

        if ($this->exists($item)) {
            throw new InvalidArgumentException('Item already exists in the collection.');
        }

        $this->records[$item->name][] = $item;
    }

    public function replace(Element|Attribute $oldItem, Element|Attribute $newItem): void
    {
        if (! $this->exists($oldItem)) {
            throw new InvalidArgumentException('Item does not exist in the collection.');
        }

        if (get_class($newItem) !== $this->dataType) {
            throw new InvalidArgumentException('Item must be of type ' . $this->dataType);
        }

        $index = $this->getItemIndex($oldItem);
        $this->records[$oldItem->name][$index] = $newItem;
    }

    public function remove(Element|Attribute $item): void
    {
        if (! $this->isSet($item->name)) {
            throw new InvalidArgumentException('Item is not set in the collection.');
        }

        if (! $this->exists($item)) {
            throw new InvalidArgumentException('Item does not exist in the collection.');
        }

        unset($this->records[$item->name][$this->getItemIndex($item)]);
        sort($this->records[$item->name]);
        if (empty($this->records[$item->name])) {
            unset($this->records[$item->name]);
        }
    }

    public function exists(Element|Attribute $item): bool
    {
        return $this->isSet($item->name) && in_array($item, $this->records[$item->name], true);
    }

    public function isSet(string $targetName): bool
    {
        return isset($this->records[$targetName]) && ! empty($this->records[$targetName]);
    }

    public function count(): int
    {
        return count($this->records);
    }

    public function countItem(string $targetName): int
    {
        if (! $this->isSet($targetName)) {
            throw new InvalidArgumentException('Item is not set in the collection.');
        }

        return count($this->records[$targetName]);
    }

    public function isEmpty(): bool
    {
        return count($this->records) === 0;
    }

    public function uSort(callable $callback): void
    {
        usort($this->records, $callback);
    }

    public function uSortItem(string $targetName, callable $callback): void
    {
        if (! $this->isSet($targetName)) {
            throw new InvalidArgumentException('Item is not set in the collection.');
        }

        usort($this->records[$targetName], $callback);
    }

    public function get(string $targetName): array
    {
        if (! $this->isSet($targetName)) {
            throw new InvalidArgumentException('Item is not set in the collection.');
        }

        return $this->records[$targetName];
    }

    public function getAll(): array
    {
        $allItems = [];
        foreach ($this->records as $items) {
            $allItems = array_merge($allItems, $items);
        }

        return $allItems;
    }

    public function getKeys(): array
    {
        return array_keys($this->records);
    }

    private function getItemIndex(Element|Attribute $item): int
    {
        if (! $this->exists($item)) {
            throw new InvalidArgumentException('Item does not exist in the collection.');
        }

        return array_search($item, $this->records[$item->name], true);
    }
}
