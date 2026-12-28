<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\Logradouro;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('Logradouro', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects';
        $sut = $nameSpace . '\\Logradouro';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if extends DFeElement', function () {
        $sut = new Logradouro('parentTag');
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(Logradouro::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('xLgr');
            });
        });
    });

    describe('methods', function () {
        describe('validateTagAttributes', function () {
            test('Should fail if an attribute is provided', function () {
                $fieldName = Logradouro::FIELD_NAME;
                $validationResult = $this->invokeValidation(Logradouro::class, 'validateTagAttributes', "<{$fieldName} attribute=\"aValue\"></{$fieldName}>");
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () {
            test('Should fail if an element is provided', function () {
                $fieldName = Logradouro::FIELD_NAME;
                $validationResult = $this->invokeValidation(Logradouro::class, 'validateTagElements', "<{$fieldName}><unallowed/></{$fieldName}>");
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should succeed in border cases', function (string $candidate) {
                $element = new Element;
                $element->name = Logradouro::FIELD_NAME;
                $element->value = $candidate;
                $validationResult = $this->invokeValidation(Logradouro::class, 'validateTagValue', $element);

                expect($validationResult)
                    ->toBeInstanceOf(Result::class)
                    ->and($validationResult->isSuccess())->toBeTrue();
            })->with([
                'min_length' => 'AB',
                'max_length' => 'STRING WITH SIXTY CHARACTERS STRING WITH SIXTY CHARACTERS AB',
            ]);

            test('Should fail if an invalid value is provided', function (mixed $candidate) {
                $element = new Element;
                $element->name = Logradouro::FIELD_NAME;
                $element->value = $candidate;
                $validationResult = $this->invokeValidation(Logradouro::class, 'validateTagValue', $element);

                expect($validationResult->isFailure())->toBeTrue();
            })->with([
                'null' => null,
                'empty string' => '',
                'too short' => 'A',
                'too long' => 'STRING WITH SIXTY ONE CHARACTERS STRING WITH SIXTY ONE ABCDEF',
                'leading space' => ' STREET',
                'trailing space' => 'STREET ',
                'nested spaces' => 'STREET WITH  SPACES',
            ]);
        });
    });
});
