<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\CodigoFiscal;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('CodigoFiscal', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\\Domain\\Invoices\\NFe\\v4_00\\ValueObjects';
        $sut = $nameSpace . '\\CodigoFiscal';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if extends DFeElement', function () {
        $sut = new CodigoFiscal('parentTag');
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(CodigoFiscal::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('CFOP');
            });
        });
    });

    $buildElement = function (string $xmlString): Element {
        $element = new Element;
        $element->parse($xmlString);

        return $element;
    };

    $invokeValidation = function (string $methodName, Element $element) {
        $valueObject = new CodigoFiscal('parentTag');
        $validationMethod = new ReflectionMethod($valueObject, $methodName);

        return $validationMethod->invoke($valueObject, $element);
    };

    describe('methods', function () use ($buildElement, $invokeValidation) {
        describe('validateTagAttributes', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an attribute is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = CodigoFiscal::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagAttributes', $buildElement("<{$fieldName} attribute=\"aValue\"></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an element is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = CodigoFiscal::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagElements', $buildElement("<{$fieldName}><unallowed/></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should succeed with valid CFOP codes', function (string $candidate) {
                $element = new Element;
                $element->name = 'CFOP';
                $element->value = $candidate;
                $codigoFiscal = new CodigoFiscal('parentTag');
                $sut = new ReflectionMethod($codigoFiscal, 'validateTagValue');
                $sutResponse = $sut->invoke($codigoFiscal, $element);
                expect($sutResponse)->toBeInstanceOf(Result::class);
                if ($sutResponse->isFailure()) {
                    $this->fail(json_encode($sutResponse->getError()));
                }

                expect($sutResponse->isSuccess())->toBeTrue();
            })->with([
                'intrastate' => '5102',
                'interstate' => '6102',
                'exterior' => '7102',
                'purchase' => '1102',
            ]);

            test('Should fail if value is empty', function () {
                $candidate = '';
                $element = new Element;
                $element->name = 'CFOP';
                $element->value = $candidate;
                $codigoFiscal = new CodigoFiscal('parentTag');
                $sut = new ReflectionMethod($codigoFiscal, 'validateTagValue');
                $sutResponse = $sut->invoke($codigoFiscal, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if value has invalid length', function (string $candidate) {
                $element = new Element;
                $element->name = 'CFOP';
                $element->value = $candidate;
                $codigoFiscal = new CodigoFiscal('parentTag');
                $sut = new ReflectionMethod($codigoFiscal, 'validateTagValue');
                $sutResponse = $sut->invoke($codigoFiscal, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            })->with([
                'too_short' => '510',
                'too_long' => '51021',
            ]);

            test('Should fail if non-numeric or formatted value is provided', function (string $candidate) {
                $element = new Element;
                $element->name = 'CFOP';
                $element->value = $candidate;
                $codigoFiscal = new CodigoFiscal('parentTag');
                $sut = new ReflectionMethod($codigoFiscal, 'validateTagValue');
                $sutResponse = $sut->invoke($codigoFiscal, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            })->with([
                'masked' => '5.102',
                'alphanumeric' => '51A0',
            ]);

            test('Should fail if a numeric value with spaces is provided', function (string $candidate) {
                $element = new Element;
                $element->name = 'CFOP';
                $element->value = $candidate;
                $codigoFiscal = new CodigoFiscal('parentTag');
                $sut = new ReflectionMethod($codigoFiscal, 'validateTagValue');
                $sutResponse = $sut->invoke($codigoFiscal, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            })->with([
                'leading space' => ' 5102',
                'trailing space' => '5102 ',
                'middle space' => '51 02',
            ]);
        });
    });
});
