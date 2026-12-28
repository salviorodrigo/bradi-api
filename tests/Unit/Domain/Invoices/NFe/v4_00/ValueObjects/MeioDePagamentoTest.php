<?php

declare(strict_types=1);

use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\MeioDePagamento;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('MeioDePagamento', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\\Domain\\Invoices\\NFe\\v4_00\\ValueObjects';
        $sut = $nameSpace . '\\MeioDePagamento';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if extends DFeElement', function () {
        $sut = new MeioDePagamento('parentTag');
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(MeioDePagamento::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('tPag');
            });
        });
    });

    $buildElement = function (string $xmlString): Element {
        $element = new Element;
        $element->parse($xmlString);

        return $element;
    };

    $invokeValidation = function (string $methodName, Element $element) {
        $valueObject = new MeioDePagamento('parentTag');
        $validationMethod = new ReflectionMethod($valueObject, $methodName);

        return $validationMethod->invoke($valueObject, $element);
    };

    describe('methods', function () use ($buildElement, $invokeValidation) {
        describe('validateTagAttributes', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an attribute is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = MeioDePagamento::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagAttributes', $buildElement("<{$fieldName} attribute=\"aValue\"></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an element is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = MeioDePagamento::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagElements', $buildElement("<{$fieldName}><unallowed/></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should succeed if a valid tPag value is provided', function ($candidate) {
                $xmlString = "<tPag>{$candidate}</tPag>";
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $targetClass = new MeioDePagamento('parentTag');
                $sut = new ReflectionMethod($targetClass, 'validateTagValue');
                $sutResponse = $sut->invoke($targetClass, $xmlElement);
                expect($sutResponse->isSuccess())->toBeTrue();
            })->with([
                'Dinheiro' => '01',
                'Cheque' => '02',
                'Cartão de Crédito' => '03',
                'Cartão de Débito' => '04',
                'Crédito Loja' => '05',
                'Vale Alimentação' => '10',
                'Vale Refeição' => '11',
                'Vale Presente' => '12',
                'Vale Combustível' => '13',
                'Boleto Bancário' => '15',
                'Depósito Bancário' => '16',
                'Pagamento Instantâneo (PIX)' => '17',
                'Transferência bancária, Carteira Digital' => '18',
                'Programa de fidelidade, Cashback, Crédito Virtual' => '19',
                'Sem pagamento' => '90',
                'Outros' => '99',
            ]);

            test('Should fail if a non numeric value is provided', function () {
                $candidate = 'iaValue';
                $xmlString = "<tPag>{$candidate}</tPag>";
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $targetClass = new MeioDePagamento('parentTag');
                $sut = new ReflectionMethod($targetClass, 'validateTagValue');
                $sutResponse = $sut->invoke($targetClass, $xmlElement);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if out-of-range value is provided', function ($candidate) {
                $xmlString = "<tPag>{$candidate}</tPag>";
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $targetClass = new MeioDePagamento('parentTag');
                $sut = new ReflectionMethod($targetClass, 'validateTagValue');
                $sutResponse = $sut->invoke($targetClass, $xmlElement);
                expect($sutResponse->isFailure())->toBeTrue();
            })->with([
                'one digit' => '1',
                'zero zero' => '00',
                'six' => '06',
                'nine' => '09',
                'fourteen' => '14',
                'twenty' => '20',
                'eighty nine' => '89',
                'ninety one' => '91',
                'ninety eight' => '98',
                'greater than maximum' => '100',
            ]);
        });
    });
});
