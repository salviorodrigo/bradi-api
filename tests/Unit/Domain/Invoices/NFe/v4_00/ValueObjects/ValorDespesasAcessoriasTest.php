<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\ValorDespesasAcessorias;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('ValorDespesasAcessorias', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects';
        $sut = $nameSpace . '\\ValorDespesasAcessorias';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if extends DFeElement', function () {
        $sut = new ValorDespesasAcessorias('parentTag');
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(ValorDespesasAcessorias::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('vOutro');
            });
        });
    });

    $buildElement = function (string $xmlString): Element {
        $element = new Element;
        $element->parse($xmlString);

        return $element;
    };

    $invokeValidation = function (string $methodName, Element $element) {
        $valueObject = new ValorDespesasAcessorias('parentTag');
        $validationMethod = new ReflectionMethod($valueObject, $methodName);

        return $validationMethod->invoke($valueObject, $element);
    };

    describe('methods', function () use ($buildElement, $invokeValidation) {
        describe('validateTagAttributes', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an attribute is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = ValorDespesasAcessorias::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagAttributes', $buildElement("<{$fieldName} attribute=\"aValue\"></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an element is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = ValorDespesasAcessorias::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagElements', $buildElement("<{$fieldName}><unallowed/></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should succeed in border cases', function (string $candidate) {
                $element = new Element;
                $element->name = 'vOutro';
                $element->value = $candidate;
                $targetClass = new ValorDespesasAcessorias('parentTag');
                $sut = new ReflectionMethod($targetClass, 'validateTagValue');
                $sutResponse = $sut->invoke($targetClass, $element);
                expect($sutResponse)->toBeInstanceOf(Result::class);
                if ($sutResponse->isFailure()) {
                    $this->fail(json_encode($sutResponse->getError()));
                }

                expect($sutResponse->isSuccess())->toBeTrue();
            })->with([
                'standard' => '10.00',
                'with_cents' => '125.45',
                'min' => '0.01',
                'max' => '9999999999999.99',
            ]);

            test('Should fail if less than minimum is provided', function () {
                $candidate = '0.00';
                $element = new Element;
                $element->name = 'vOutro';
                $element->value = $candidate;
                $targetClass = new ValorDespesasAcessorias('parentTag');
                $sut = new ReflectionMethod($targetClass, 'validateTagValue');
                $sutResponse = $sut->invoke($targetClass, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if greater than max is provided', function () {
                $candidate = '10000000000000.00';
                $element = new Element;
                $element->name = 'vOutro';
                $element->value = $candidate;
                $targetClass = new ValorDespesasAcessorias('parentTag');
                $sut = new ReflectionMethod($targetClass, 'validateTagValue');
                $sutResponse = $sut->invoke($targetClass, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if more than 2 decimal places is provided', function () {
                $candidate = '10.123';
                $element = new Element;
                $element->name = 'vOutro';
                $element->value = $candidate;
                $targetClass = new ValorDespesasAcessorias('parentTag');
                $sut = new ReflectionMethod($targetClass, 'validateTagValue');
                $sutResponse = $sut->invoke($targetClass, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if non-numeric value is provided', function () {
                $candidate = '10A';
                $element = new Element;
                $element->name = 'vOutro';
                $element->value = $candidate;
                $targetClass = new ValorDespesasAcessorias('parentTag');
                $sut = new ReflectionMethod($targetClass, 'validateTagValue');
                $sutResponse = $sut->invoke($targetClass, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if a numeric value with spaces is provided', function (string $candidate) {
                $element = new Element;
                $element->name = 'vOutro';
                $element->value = $candidate;
                $targetClass = new ValorDespesasAcessorias('parentTag');
                $sut = new ReflectionMethod($targetClass, 'validateTagValue');
                $sutResponse = $sut->invoke($targetClass, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            })->with([
                'leading space' => ' 10',
                'trailing space' => '10 ',
                'middle space' => '1 000',
            ]);

            test('Should fail if a value with comma as decimal separator is provided', function () {
                $candidate = '10,50';
                $element = new Element;
                $element->name = 'vOutro';
                $element->value = $candidate;
                $targetClass = new ValorDespesasAcessorias('parentTag');
                $sut = new ReflectionMethod($targetClass, 'validateTagValue');
                $sutResponse = $sut->invoke($targetClass, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });
    });
});
