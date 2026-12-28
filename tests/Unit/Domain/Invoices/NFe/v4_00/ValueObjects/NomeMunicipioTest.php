<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\NomeMunicipio;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('NomeMunicipio', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects';
        $sut = $nameSpace . '\\NomeMunicipio';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if extends DFeElement', function () {
        $sut = new NomeMunicipio('parentTag');
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(NomeMunicipio::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('xMun');
            });
        });
    });

    $buildElement = function (string $xmlString): Element {
        $element = new Element;
        $element->parse($xmlString);

        return $element;
    };

    $invokeValidation = function (string $methodName, Element $element) {
        $valueObject = new NomeMunicipio('parentTag');
        $validationMethod = new ReflectionMethod($valueObject, $methodName);

        return $validationMethod->invoke($valueObject, $element);
    };

    describe('methods', function () use ($buildElement, $invokeValidation) {
        describe('validateTagAttributes', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an attribute is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = NomeMunicipio::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagAttributes', $buildElement("<{$fieldName} attribute=\"aValue\"></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an element is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = NomeMunicipio::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagElements', $buildElement("<{$fieldName}><unallowed/></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should succeed in border cases', function (string $candidate) {
                $element = new Element;
                $element->name = 'xMun';
                $element->value = $candidate;
                $nomeMunicipio = new NomeMunicipio('parentTag');
                $sut = new ReflectionMethod($nomeMunicipio, 'validateTagValue');
                $sutResponse = $sut->invoke($nomeMunicipio, $element);
                expect($sutResponse)->toBeInstanceOf(Result::class);
                if ($sutResponse->isFailure()) {
                    $this->fail(json_encode($sutResponse->getError()));
                }

                expect($sutResponse->isSuccess())->toBeTrue();
            })->with([
                'min_length' => 'AB',
                'max_length' => 'STRING WITH SIXTY CHARACTERS STRING WITH SIXTY CHARACTERS AB',
            ]);

            test('Should fail if value is empty', function () {
                $candidate = '';
                $element = new Element;
                $element->name = 'xMun';
                $element->value = $candidate;
                $nomeMunicipio = new NomeMunicipio('parentTag');
                $sut = new ReflectionMethod($nomeMunicipio, 'validateTagValue');
                $sutResponse = $sut->invoke($nomeMunicipio, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if value is too short', function () {
                $candidate = 'A';
                $element = new Element;
                $element->name = 'xMun';
                $element->value = $candidate;
                $nomeMunicipio = new NomeMunicipio('parentTag');
                $sut = new ReflectionMethod($nomeMunicipio, 'validateTagValue');
                $sutResponse = $sut->invoke($nomeMunicipio, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if value is too long', function () {
                $candidate = 'STRING WITH SIXTY ONE CHARACTERS STRING WITH SIXTY ONE ABCDEF';
                $element = new Element;
                $element->name = 'xMun';
                $element->value = $candidate;
                $nomeMunicipio = new NomeMunicipio('parentTag');
                $sut = new ReflectionMethod($nomeMunicipio, 'validateTagValue');
                $sutResponse = $sut->invoke($nomeMunicipio, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if a text value with invalid spaces is provided', function (string $candidate) {
                $element = new Element;
                $element->name = 'xMun';
                $element->value = $candidate;
                $nomeMunicipio = new NomeMunicipio('parentTag');
                $sut = new ReflectionMethod($nomeMunicipio, 'validateTagValue');
                $sutResponse = $sut->invoke($nomeMunicipio, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            })->with([
                'leading space' => ' CITY',
                'trailing space' => 'CITY ',
                'nested spaces' => 'CITY WITH  SPACES',
            ]);
        });
    });
});
