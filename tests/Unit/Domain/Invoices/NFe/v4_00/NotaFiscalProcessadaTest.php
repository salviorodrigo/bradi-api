<?php

declare(strict_types=1);

use BradiApi\Domain\Invoices\NFe\v4_00\NotaFiscalProcessada;
use BradiApi\Domain\Invoices\Templates\DFeElement;

describe('NotaFiscalProcessada', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00';
        $sut = $nameSpace . '\\NotaFiscalProcessada';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if extends DFeElement', function () {
        $sut = new NotaFiscalProcessada;
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(NotaFiscalProcessada::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('nfeProc');
            });
        });

        describe('$NFe', function () {
            test('Should be declared', function () {
                $sut = new NotaFiscalProcessada;
                expect($sut)->toHaveProperty('NFe');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(NotaFiscalProcessada::class);
                $reflectedProperty = $reflection->getProperty('NFe');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(NotaFiscalProcessada::class);
                $reflectedProperty = $reflection->getProperty('NFe');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        });

        describe('$protNFe', function () {
            test('Should be declared', function () {
                $sut = new NotaFiscalProcessada;
                expect($sut)->toHaveProperty('protNFe');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(NotaFiscalProcessada::class);
                $reflectedProperty = $reflection->getProperty('protNFe');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(NotaFiscalProcessada::class);
                $reflectedProperty = $reflection->getProperty('protNFe');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        })->skip();
    });

    describe('methods', function () {
        describe('validateTagAttributes', function () {
            test('Should succeed if all required attribute is provided', function () {
                $sutResponse = $this->invokeValidation(NotaFiscalProcessada::class, 'validateTagAttributes', '<nfeProc versao="4.00"><NFe></NFe><protNFe></protNFe></nfeProc>');
                expect($sutResponse->isSuccess())->toBeTrue();
            });
        });

        describe('validateTagAttributes', function () {
            test('Should fail if an unnallowed attribute is provided', function () {
                $sutResponse = $this->invokeValidation(NotaFiscalProcessada::class, 'validateTagAttributes', '<nfeProc versao="4.00" unnallowed="value"><NFe></NFe><protNFe></protNFe></nfeProc>');
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () {
            test('Should succeed if all required tags is provided', function () {
                $sutResponse = $this->invokeValidation(NotaFiscalProcessada::class, 'validateTagElements', '<nfeProc versao="4.00"><NFe></NFe><protNFe></protNFe></nfeProc>');
                expect($sutResponse->isSuccess())->toBeTrue();
            });

            test('Should fail if NFe tag isnt provided', function () {
                $sutResponse = $this->invokeValidation(NotaFiscalProcessada::class, 'validateTagElements', '<nfeProc versao="4.00"><protNFe></protNFe></nfeProc>');
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if protNFe tag isnt provided', function () {
                $sutResponse = $this->invokeValidation(NotaFiscalProcessada::class, 'validateTagElements', '<nfeProc versao="4.00"><NFe></NFe></nfeProc>');
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if unallowed tag is provided', function () {
                $sutResponse = $this->invokeValidation(NotaFiscalProcessada::class, 'validateTagElements', '<nfeProc versao="4.00"><unallowed></unallowed><NFe></NFe><protNFe></protNFe></nfeProc>');
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should fail if a value is provided', function () {
                $sutResponse = $this->invokeValidation(NotaFiscalProcessada::class, 'validateTagValue', '<nfeProc versao="4.00">value</nfeProc>');
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });
    });
});
