<?php

declare(strict_types=1);

namespace BradiApi\Domain\Xml\ValueObjects;

use InvalidArgumentException;

final class ElementList
{
    /** @param  array<string, array<Element>>  $records[elementName => Element[]] */
    public array $records = [];

    public function add(Element $child): void
    {
        if ($this->exists($child)) {
            throw new InvalidArgumentException('The same Element instance is already present in this list.');
        }

        $this->records[$child->name][] = $child;
    }

    public function indexOf(Element $element): ?int
    {
        if (! array_key_exists($element->name, $this->records)) {
            return null;
        }

        return array_find_key($this->records[$element->name], fn (Element $record) => $record == $element);
    }

    public function remove(Element $element): void
    {
        if ($this->exists($element)) {
            unset($this->records[$element->name][$this->indexOf($element)]);
        }

        if (empty($this->records[$element->name])) {
            unset($this->records[$element->name]);

            return;
        }

        $this->records[$element->name] = array_values($this->records[$element->name]);
    }

    public function exists(Element $element): bool
    {
        return $this->indexOf($element) !== null;
    }

    /** @return array<Element>|Element|null */
    public function __get(string $name): array|Element|null
    {
        $elements = $this->records[$name] ?? [];
        if (count($elements) > 1) {
            return $elements;
        }

        return array_first($elements);
    }

    public function __toString(): string
    {
        $xmlString = '';
        foreach ($this->records as $elements) {
            foreach ($elements as $element) {
                $xmlString .= (string) $element;
            }
        }

        return $xmlString;
    }
}
