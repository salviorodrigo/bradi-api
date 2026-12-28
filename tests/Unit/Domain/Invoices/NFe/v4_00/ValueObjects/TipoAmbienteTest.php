<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\TipoAmbiente;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('TipoAmbiente', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects';
        $sut = $nameSpace . '\\TipoAmbiente';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if extends DFeElement', function () {
        $sut = new TipoAmbiente('parentTag');
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(TipoAmbiente::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('tpAmb');
            });
        });
    });

    $buildElement = function (string $xmlString): Element {
        $element = new Element;
        $element->parse($xmlString);

        return $element;
    };

    $invokeValidation = function (string $methodName, Element $element) {
        $valueObject = new TipoAmbiente('parentTag');
        $validationMethod = new ReflectionMethod($valueObject, $methodName);

        return $validationMethod->invoke($valueObject, $element);
    };

    describe('methods', function () use ($buildElement, $invokeValidation) {
        describe('validateTagAttributes', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an attribute is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = TipoAmbiente::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagAttributes', $buildElement("<{$fieldName} attribute=\"aValue\"></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an element is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = TipoAmbiente::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagElements', $buildElement("<{$fieldName}><unallowed/></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should succeed in valid options', function (string $candidate) {
                $element = new Element;
                $element->name = 'tpAmb';
                $element->value = $candidate;
                $tipoAmbiente = new TipoAmbiente('parentTag');
                $sut = new ReflectionMethod($tipoAmbiente, 'validateTagValue');
                $sutResponse = $sut->invoke($tipoAmbiente, $element);
                expect($sutResponse)->toBeInstanceOf(Result::class);
                if ($sutResponse->isFailure()) {
                    $this->fail(json_encode($sutResponse->getError()));
                }

                expect($sutResponse->isSuccess())->toBeTrue();
            })->with([
                'production' => '1',
                'homologation' => '2',
            ]);

            test('Should fail if value is empty', function () {
                $candidate = '';
                $element = new Element;
                $element->name = 'tpAmb';
                $element->value = $candidate;
                $tipoAmbiente = new TipoAmbiente('parentTag');
                $sut = new ReflectionMethod($tipoAmbiente, 'validateTagValue');
                $sutResponse = $sut->invoke($tipoAmbiente, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if value is out of range', function (string $candidate) {
                $element = new Element;
                $element->name = 'tpAmb';
                $element->value = $candidate;
                $tipoAmbiente = new TipoAmbiente('parentTag');
                $sut = new ReflectionMethod($tipoAmbiente, 'validateTagValue');
                $sutResponse = $sut->invoke($tipoAmbiente, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            })->with([
                'zero' => '0',
                'three' => '3',
            ]);

            test('Should fail if non-numeric value is provided', function () {
                $candidate = 'P';
                $element = new Element;
                $element->name = 'tpAmb';
                $element->value = $candidate;
                $tipoAmbiente = new TipoAmbiente('parentTag');
                $sut = new ReflectionMethod($tipoAmbiente, 'validateTagValue');
                $sutResponse = $sut->invoke($tipoAmbiente, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if a numeric value with spaces is provided', function (string $candidate) {
                $element = new Element;
                $element->name = 'tpAmb';
                $element->value = $candidate;
                $tipoAmbiente = new TipoAmbiente('parentTag');
                $sut = new ReflectionMethod($tipoAmbiente, 'validateTagValue');
                $sutResponse = $sut->invoke($tipoAmbiente, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            })->with([
                'leading space' => ' 1',
                'trailing space' => '2 ',
            ]);

            test('Should fail if value has invalid length', function () {
                $candidate = '01';
                $element = new Element;
                $element->name = 'tpAmb';
                $element->value = $candidate;
                $tipoAmbiente = new TipoAmbiente('parentTag');
                $sut = new ReflectionMethod($tipoAmbiente, 'validateTagValue');
                $sutResponse = $sut->invoke($tipoAmbiente, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });
    });
});
