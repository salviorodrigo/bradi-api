<?php

namespace BradiApi\Tests;

use BradiApi\Domain\Xml\ValueObjects\Element;

abstract class XmlTestCase extends TestCase
{
    protected function makeElement(string $xmlString): Element
    {
        $element = new Element;
        $element->parse($xmlString);

        return $element;
    }

    /** @return array<Element> */
    protected function makeElements(int $amount, string $name = 'item'): array
    {
        $elements = [];
        for ($position = 0; $position < $amount; $position++) {
            $element = new Element;
            $element->name = $name;
            $elements[] = $element;
        }

        return $elements;
    }
}
