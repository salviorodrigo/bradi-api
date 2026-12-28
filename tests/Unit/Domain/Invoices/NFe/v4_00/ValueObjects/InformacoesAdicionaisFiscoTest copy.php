<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\InformacoesComplementaresContribuinte;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('InformacoesComplementaresContribuinte', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects';
        $sut = $nameSpace . '\\InformacoesComplementaresContribuinte';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if extends DFeElement', function () {
        $sut = new InformacoesComplementaresContribuinte('parentTag');
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(InformacoesComplementaresContribuinte::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('infCpl');
            });
        });

        describe('CHILD_ELEMENTS_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(InformacoesComplementaresContribuinte::class);
                $reflectedProperty = $reflection->getConstant('CHILD_ELEMENTS_ON_SEQUENCE');
                expect($reflectedProperty)->toBe([]);
            });
        });

        describe('CHILD_ATTRIBUTES_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(InformacoesComplementaresContribuinte::class);
                $reflectedProperty = $reflection->getConstant('CHILD_ATTRIBUTES_ON_SEQUENCE');
                expect($reflectedProperty)->toBe([]);
            });
        });
    });

    describe('methods', function () {
        describe('validateTagAttributes', function () {
            test('Should fail if an attribute is provided', function () {
                $fieldName = InformacoesComplementaresContribuinte::FIELD_NAME;
                $validationResult = $this->invokeValidation(
                    InformacoesComplementaresContribuinte::class,
                    'validateTagAttributes',
                    "<{$fieldName} attribute=\"aValue\"></{$fieldName}>"
                );
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () {
            test('Should fail if an element is provided', function () {
                $fieldName = InformacoesComplementaresContribuinte::FIELD_NAME;
                $validationResult = $this->invokeValidation(
                    InformacoesComplementaresContribuinte::class,
                    'validateTagElements',
                    "<{$fieldName}><unallowed/></{$fieldName}>"
                );
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should succeed in border cases', function (string $candidate) {
                $element = new Element;
                $element->name = InformacoesComplementaresContribuinte::FIELD_NAME;
                $element->value = $candidate;
                $validationResult = $this->invokeValidation(InformacoesComplementaresContribuinte::class, 'validateTagValue', $element);

                expect($validationResult)
                    ->toBeInstanceOf(Result::class)
                    ->and($validationResult->isSuccess())->toBeTrue();
            })->with([
                'min_length' => 'A',
                'max_length' => str_repeat('A', 2000),
            ]);

            test('Should fail if an invalid value is provided', function (mixed $candidate) {
                $element = new Element;
                $element->name = InformacoesComplementaresContribuinte::FIELD_NAME;
                $element->value = $candidate;
                $validationResult = $this->invokeValidation(InformacoesComplementaresContribuinte::class, 'validateTagValue', $element);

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
