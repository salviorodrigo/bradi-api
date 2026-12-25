<?php

declare(strict_types=1);

namespace BradiApi\Domain\Xml\ValueObjects;

use InvalidArgumentException;

class Attribute
{
    public function __construct(
        public readonly string $name,
        public ?string $value,
    ) {}

    public function registerIn(Element $element): void
    {
        if (! isset($element->attributes)) {
            $element->attributes = new Collection($element->name, Attribute::class);
        }

        if ($element->attributes->exists($this)) {
            throw new InvalidArgumentException('Attribute already exists.');
        }

        $element->attributes->add($this);
    }

    public function isAttachedTo(Element $element): bool
    {
        return $element->attributes->exists($this);
    }

    public function detachFrom(Element $element): void
    {
        if (! isset($element->attributes)) {
            throw new InvalidArgumentException('Attribute collection does not exist.');
        }

        if (! $element->attributes->isSet($this->name)) {
            throw new InvalidArgumentException('Attribute is not set in the attributes collection.');
        }

        if (! $element->attributes->exists($this)) {
            throw new InvalidArgumentException('Attribute is not present in the attributes collection.');
        }

        $element->attributes->remove($this);
    }

    public function __toString(): string
    {
        if ($this->value === null || $this->value === '') {
            return '';
        }

        return $this->name . '="' . $this->value . '"';
    }
}
