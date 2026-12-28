<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\InformacoesAdicionaisFisco;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('InformacoesAdicionaisFisco', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects';
        $sut = $nameSpace . '\\InformacoesAdicionaisFisco';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if extends DFeElement', function () {
        $sut = new InformacoesAdicionaisFisco('parentTag');
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(InformacoesAdicionaisFisco::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('infAdFisco');
            });
        });

        describe('CHILD_ELEMENTS_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(InformacoesAdicionaisFisco::class);
                $reflectedProperty = $reflection->getConstant('CHILD_ELEMENTS_ON_SEQUENCE');
                expect($reflectedProperty)->toBe([]);
            });
        });

        describe('CHILD_ATTRIBUTES_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(InformacoesAdicionaisFisco::class);
                $reflectedProperty = $reflection->getConstant('CHILD_ATTRIBUTES_ON_SEQUENCE');
                expect($reflectedProperty)->toBe([]);
            });
        });
    });

    $buildElement = function (string $xmlString): Element {
        $element = new Element;
        $element->parse($xmlString);

        return $element;
    };

    $invokeValidation = function (string $methodName, Element $element) {
        $additionalInfo = new InformacoesAdicionaisFisco('parentTag');
        $validationMethod = new ReflectionMethod($additionalInfo, $methodName);

        return $validationMethod->invoke($additionalInfo, $element);
    };

    describe('methods', function () use ($buildElement, $invokeValidation) {
        describe('validateTagAttributes', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an attribute is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = InformacoesAdicionaisFisco::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagAttributes', $buildElement("<{$fieldName} attribute=\"aValue\"></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an element is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = InformacoesAdicionaisFisco::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagElements', $buildElement("<{$fieldName}><unallowed/></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () use ($invokeValidation) {
            test('Should succeed in border cases', function (string $candidate) use ($invokeValidation) {
                $element = new Element;
                $element->name = InformacoesAdicionaisFisco::FIELD_NAME;
                $element->value = $candidate;
                $validationResult = $invokeValidation('validateTagValue', $element);

                expect($validationResult)
                    ->toBeInstanceOf(Result::class)
                    ->and($validationResult->isSuccess())->toBeTrue();
            })->with([
                'min_length' => 'A',
                'max_length' => str_repeat('A', 2000),
            ]);

            test('Should fail if an invalid value is provided', function (mixed $candidate) use ($invokeValidation) {
                $element = new Element;
                $element->name = InformacoesAdicionaisFisco::FIELD_NAME;
                $element->value = $candidate;
                $validationResult = $invokeValidation('validateTagValue', $element);

                expect($validationResult->isFailure())->toBeTrue();
            })->with([
                'null' => null,
                'empty string' => '',
                'too long' => str_repeat('A', 2001),
                'leading space' => ' INFORMACOES',
                'trailing space' => 'INFORMACOES ',
                'nested spaces' => 'INFORMACOES WITH  SPACES',
            ]);
        });
    });
});
