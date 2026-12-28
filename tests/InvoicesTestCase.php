<?php

namespace BradiApi\Tests;

use BradiApi\Domain\Xml\ValueObjects\Element;
use ReflectionMethod;

abstract class InvoicesTestCase extends TestCase
{
    protected function buildElement(string $xmlString): Element
    {
        $element = new Element;
        $element->parse($xmlString);

        return $element;
    }

    protected function invokeValidation(string $className, string $methodName, Element|string $candidate): mixed
    {
        $invoiceObject = new $className('parentTag');
        $validationMethod = new ReflectionMethod($invoiceObject, $methodName);
        $element = is_string($candidate) ? $this->buildElement($candidate) : $candidate;

        return $validationMethod->invoke($invoiceObject, $element);
    }
}
