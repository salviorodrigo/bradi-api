<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\CodigoModeloDocumentoFiscal;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('CodigoModeloDocumentoFiscal', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\\Domain\\Invoices\\NFe\\v4_00\\ValueObjects';
        $sut = $nameSpace . '\\CodigoModeloDocumentoFiscal';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if extends DFeElement', function () {
        $sut = new CodigoModeloDocumentoFiscal('parentTag');
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(CodigoModeloDocumentoFiscal::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('mod');
            });
        });
    });

    describe('methods', function () {
        describe('validateTagAttributes', function () {
            test('Should fail if an attribute is provided', function () {
                $fieldName = CodigoModeloDocumentoFiscal::FIELD_NAME;
                $validationResult = $this->invokeValidation(CodigoModeloDocumentoFiscal::class, 'validateTagAttributes', "<{$fieldName} attribute=\"aValue\"></{$fieldName}>");
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () {
            test('Should fail if an element is provided', function () {
                $fieldName = CodigoModeloDocumentoFiscal::FIELD_NAME;
                $validationResult = $this->invokeValidation(CodigoModeloDocumentoFiscal::class, 'validateTagElements', "<{$fieldName}><unallowed/></{$fieldName}>");
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should succeed with valid values', function (string $candidate) {
                $element = new Element;
                $element->name = 'mod';
                $element->value = $candidate;
                $instance = new CodigoModeloDocumentoFiscal('parentTag');
                $sut = new ReflectionMethod($instance, 'validateTagValue');
                $sutResponse = $sut->invoke($instance, $element);
                expect($sutResponse)->toBeInstanceOf(Result::class);
                if ($sutResponse->isFailure()) {
                    $this->fail(json_encode($sutResponse->getError()));
                }
                expect($sutResponse->isSuccess())->toBeTrue();
            })->with([
                'nfe' => '55',
                'nfce' => '65',
            ]);

            test('Should fail if value is invalid', function (string $candidate) {
                $element = new Element;
                $element->name = 'mod';
                $element->value = $candidate;
                $instance = new CodigoModeloDocumentoFiscal('parentTag');
                $sut = new ReflectionMethod($instance, 'validateTagValue');
                $sutResponse = $sut->invoke($instance, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            })->with([
                'empty' => '',
                'leading_space' => ' 55',
                'trailing_space' => '55 ',
                'middle_space' => '5 5',
                'alphabetic' => '5A',
                'out_of_range_54' => '54',
                'out_of_range_56' => '56',
                'out_of_range_64' => '64',
                'out_of_range_66' => '66',
                'too_long' => '055',
                'too_short' => '5',
            ]);
        });
    });
});
