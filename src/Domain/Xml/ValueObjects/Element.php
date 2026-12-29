<?php

declare(strict_types=1);

namespace BradiApi\Domain\Xml\ValueObjects;

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Xml\Protocols\XmlIterator;
use BradiApi\Infra\Parses\XmlStringIterator;
use InvalidArgumentException;

class Element
{
    public string $name;
    public ?string $value;

    public Collection $attributes;
    public Collection $children;

    public function __construct(private readonly XmlIterator $iterator = new XmlStringIterator)
    {
        $this->attributes = new Collection('attributes', Attribute::class);
        $this->children = new Collection('children', Element::class);
    }

    public function add(Attribute|Element $child): void
    {
        $child->registerIn($this);
    }

    public function exists(string $childName): bool
    {
        return (isset($this->children) && $this->children->isSet($childName)) || (isset($this->attributes) && $this->attributes->isSet($childName));
    }

    public function update(Element|Attribute $oldChild, Element|Attribute $newChild): void
    {
        if (! $oldChild->isAttachedTo($this)) {
            throw new InvalidArgumentException('Old child does not exist.');
        }

        if ($oldChild::class !== $newChild::class) {
            throw new InvalidArgumentException('Cannot replace an Element with an Attribute or vice versa.');
        }

        $this->remove($oldChild);
        $this->add($newChild);
    }

    public function remove(Attribute|Element $target): void
    {
        if (! $target->isAttachedTo($this)) {
            throw new InvalidArgumentException('Target is not attached to this element.');
        }

        $target->detachFrom($this);
    }

    public function parse(mixed $rawData): Result
    {
        $loaderResponse = $this->iterator->loadFrom($rawData);
        if ($loaderResponse->isFailure()) {
            return $loaderResponse;
        }

        $this->name = $this->iterator->name;
        $this->value = $this->iterator->value;
        foreach ($this->iterator->attributes as $attributeName => $attributeValue) {
            $this->add(new Attribute($attributeName, $attributeValue));
        }

        foreach ($this->iterator->children as $target) {
            $targetElement = new Element;
            $targetElement->parse($target);
            $this->add($targetElement);
        }

        return Result::makeSuccess($this);
    }

    public function registerIn(Element $element): void
    {
        if (! isset($element->children)) {
            $element->children = new Collection('children', Element::class);
        }

        if ($element->children->exists($this)) {
            throw new InvalidArgumentException('Child already exists.');
        }

        $element->children->add($this);
    }

    public function isAttachedTo(Element $element): bool
    {
        return $element->children->exists($this);
    }

    public function detachFrom(Element $element): void
    {
        if (! isset($element->children)) {
            throw new InvalidArgumentException('Child collection does not exist.');
        }

        if (! $element->children->isSet($this->name)) {
            throw new InvalidArgumentException('Child is not set in the children collection.');
        }

        if (! $element->children->exists($this)) {
            throw new InvalidArgumentException('Child is not present in the children collection.');
        }

        $element->children->remove($this);
    }

    public function list(string $name): array
    {
        if ((isset($this->attributes) && $this->attributes->isSet($name)) && (isset($this->children) && $this->children->isSet($name))) {
            throw new InvalidArgumentException('Ambiguous reference: both attribute and child exist with the same name.');
        }

        if (isset($this->attributes) && $this->attributes->isSet($name)) {
            return $this->attributes->get($name);
        }

        if (isset($this->children) && $this->children->isSet($name)) {
            return $this->children->get($name);
        }

        return [];
    }

    public function __get(string $name): Attribute|Element|array|null
    {
        $thisResponse = $this->list($name);
        if (count($thisResponse) > 1) {
            return $thisResponse;
        }

        return array_first($thisResponse);
    }

    public function __toString(): string
    {
        $hasValue = isset($this->value) && $this->value !== null && $this->value !== '';
        $hasChildren = isset($this->children) && ! $this->children->isEmpty();
        $hasAttributes = isset($this->attributes) && ! $this->attributes->isEmpty();

        $xmlString = '<' . $this->name;
        if ($hasAttributes) {
            $xmlString .= array_reduce(
                $this->attributes->getAll(),
                fn ($carryString, $attribute) => $carryString . ' ' . (string) $attribute,
                ''
            );
        }

        if (! $hasValue && ! $hasChildren) {
            return $xmlString . '/>';
        }

        $xmlString .= '>';
        $xmlString .= $this->value ?? '';
        if ($hasChildren) {
            $xmlString .= array_reduce(
                $this->children->getAll(),
                fn ($carryString, $child) => $carryString . (string) $child,
                ''
            );
        }
        $xmlString .= '</' . $this->name . '>';

        return $xmlString;
    }
}
