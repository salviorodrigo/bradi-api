<?php

declare(strict_types=1);

use BradiApi\Domain\Invoices\NFe\v4_00\ProtocoloNotaFiscal;
use BradiApi\Domain\Invoices\Templates\DFeElement;

describe('ProtocoloNotaFiscal', function () {
    test('Should succeed if ProtocoloNotaFiscal is declared', function () {
        $namespace = 'BradiApi\Domain\Invoices\NFe\v4_00';
        $sut = $namespace . '\\ProtocoloNotaFiscal';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if ProtocoloNotaFiscal extends DFeElement', function () {
        $sut = new ProtocoloNotaFiscal;
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(ProtocoloNotaFiscal::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('protNFe');
            });
        });

        describe('CHILD_ELEMENTS_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(ProtocoloNotaFiscal::class);
                $reflectedProperty = $reflection->getConstant('CHILD_ELEMENTS_ON_SEQUENCE');
                expect($reflectedProperty)->toBe(['infProt', 'Signature']);
            });
        });

        describe('CHILD_ATTRIBUTES_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(ProtocoloNotaFiscal::class);
                $reflectedProperty = $reflection->getConstant('CHILD_ATTRIBUTES_ON_SEQUENCE');
                expect($reflectedProperty)->toBe(['versao']);
            });
        });
    });

    describe('methods', function () {
        describe('validateTagAttributes', function () {
            test('Should succeed if required attribute is provided', function () {
                $validationResult = $this->invokeValidation(
                    ProtocoloNotaFiscal::class,
                    'validateTagAttributes',
                    '<protNFe versao="4.00"><infProt></infProt></protNFe>'
                );

                expect($validationResult->isSuccess())->toBeTrue();
            });

            test('Should fail if a required or allowed attribute is invalid', function (string $xmlString) {
                $validationResult = $this->invokeValidation(ProtocoloNotaFiscal::class, 'validateTagAttributes', $xmlString);
                expect($validationResult->isFailure())->toBeTrue();
            })->with([
                'missing versao' => '<protNFe><infProt></infProt></protNFe>',
                'not allowed attribute' => '<protNFe versao="4.00" unallowed="value"><infProt></infProt></protNFe>',
            ]);
        });

        describe('validateTagElements', function () {
            test('Should succeed if required tags are provided', function () {
                $validationResult = $this->invokeValidation(
                    ProtocoloNotaFiscal::class,
                    'validateTagElements',
                    '<protNFe versao="4.00"><infProt></infProt></protNFe>'
                );

                expect($validationResult->isSuccess())->toBeTrue();
            });

            test('Should succeed if all available tags are provided', function () {
                $validationResult = $this->invokeValidation(
                    ProtocoloNotaFiscal::class,
                    'validateTagElements',
                    '<protNFe versao="4.00"><infProt></infProt><Signature></Signature></protNFe>'
                );

                expect($validationResult->isSuccess())->toBeTrue();
            });

            test('Should fail if required tags are missing or if an unallowed tag is provided', function (string $xmlString) {
                $validationResult = $this->invokeValidation(ProtocoloNotaFiscal::class, 'validateTagElements', $xmlString);
                expect($validationResult->isFailure())->toBeTrue();
            })->with([
                'missing infProt' => '<protNFe versao="4.00"><Signature></Signature></protNFe>',
                'not allowed tag' => '<protNFe versao="4.00"><infProt></infProt><unallowed/></protNFe>',
            ]);
        });

        describe('validateTagValue', function () {
            test('Should succeed if a value is provided', function () {
                $validationResult = $this->invokeValidation(ProtocoloNotaFiscal::class, 'validateTagValue', '<protNFe versao="4.00">value</protNFe>');
                expect($validationResult->isSuccess())->toBeTrue();
            });
        });
    });
});
