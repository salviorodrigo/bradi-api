<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\ValorBaseDeCalculo;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('ValorBaseDeCalculo', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects';
        $sut = $nameSpace . '\\ValorBaseDeCalculo';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if extends DFeElement', function () {
        $sut = new ValorBaseDeCalculo('parentTag');
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(ValorBaseDeCalculo::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('vBC');
            });
        });
    });

    $buildElement = function (string $xmlString): Element {
        $element = new Element;
        $element->parse($xmlString);

        return $element;
    };

    $invokeValidation = function (string $methodName, Element $element) {
        $valueObject = new ValorBaseDeCalculo('parentTag');
        $validationMethod = new ReflectionMethod($valueObject, $methodName);

        return $validationMethod->invoke($valueObject, $element);
    };

    describe('methods', function () use ($buildElement, $invokeValidation) {
        describe('validateTagAttributes', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an attribute is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = ValorBaseDeCalculo::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagAttributes', $buildElement("<{$fieldName} attribute=\"aValue\"></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an element is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = ValorBaseDeCalculo::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagElements', $buildElement("<{$fieldName}><unallowed/></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should succeed in border cases', function (string $candidate) {
                $element = new Element;
                $element->name = 'vBC';
                $element->value = $candidate;
                $ValorBaseDeCalculo = new ValorBaseDeCalculo('parentTag');
                $sut = new ReflectionMethod($ValorBaseDeCalculo, 'validateTagValue');
                $sutResponse = $sut->invoke($ValorBaseDeCalculo, $element);
                expect($sutResponse)->toBeInstanceOf(Result::class);
                if ($sutResponse->isFailure()) {
                    $this->fail(json_encode($sutResponse->getError()));
                }

                expect($sutResponse->isSuccess())->toBeTrue();
            })->with([
                'standard' => '10.00',
                'with_cents' => '125.45',
                'zero' => '0.00',
                'max' => '9999999999999.99',
            ]);

            test('Should fail if less than 0 is provided', function () {
                $candidate = '-0.01';
                $element = new Element;
                $element->name = 'vBC';
                $element->value = $candidate;
                $ValorBaseDeCalculo = new ValorBaseDeCalculo('parentTag');
                $sut = new ReflectionMethod($ValorBaseDeCalculo, 'validateTagValue');
                $sutResponse = $sut->invoke($ValorBaseDeCalculo, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if greater than max is provided', function () {
                $candidate = '10000000000000.00';
                $element = new Element;
                $element->name = 'vBC';
                $element->value = $candidate;
                $ValorBaseDeCalculo = new ValorBaseDeCalculo('parentTag');
                $sut = new ReflectionMethod($ValorBaseDeCalculo, 'validateTagValue');
                $sutResponse = $sut->invoke($ValorBaseDeCalculo, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if more than 2 decimal places is provided', function () {
                $candidate = '10.123';
                $element = new Element;
                $element->name = 'vBC';
                $element->value = $candidate;
                $ValorBaseDeCalculo = new ValorBaseDeCalculo('parentTag');
                $sut = new ReflectionMethod($ValorBaseDeCalculo, 'validateTagValue');
                $sutResponse = $sut->invoke($ValorBaseDeCalculo, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if non-numeric value is provided', function () {
                $candidate = '10A';
                $element = new Element;
                $element->name = 'vBC';
                $element->value = $candidate;
                $ValorBaseDeCalculo = new ValorBaseDeCalculo('parentTag');
                $sut = new ReflectionMethod($ValorBaseDeCalculo, 'validateTagValue');
                $sutResponse = $sut->invoke($ValorBaseDeCalculo, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if a numeric value with spaces is provided', function (string $candidate) {
                $element = new Element;
                $element->name = 'vBC';
                $element->value = $candidate;
                $ValorBaseDeCalculo = new ValorBaseDeCalculo('parentTag');
                $sut = new ReflectionMethod($ValorBaseDeCalculo, 'validateTagValue');
                $sutResponse = $sut->invoke($ValorBaseDeCalculo, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            })->with([
                'leading space' => ' 10',
                'trailing space' => '10 ',
                'middle space' => '1 000',
            ]);

            test('Should fail if a value with comma as decimal separator is provided', function () {
                $candidate = '10,50';
                $element = new Element;
                $element->name = 'vBC';
                $element->value = $candidate;
                $ValorBaseDeCalculo = new ValorBaseDeCalculo('parentTag');
                $sut = new ReflectionMethod($ValorBaseDeCalculo, 'validateTagValue');
                $sutResponse = $sut->invoke($ValorBaseDeCalculo, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });
    });
});
