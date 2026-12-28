<?php

declare(strict_types=1);

use BradiApi\Domain\Invoices\NFe\v4_00\NotaFiscal;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('NotaFiscal', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00';
        $sut = $nameSpace . '\\NotaFiscal';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if extends DFeElement', function () {
        $sut = new NotaFiscal;
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(NotaFiscal::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('NFe');
            });
        });

        describe('$infNFe', function () {
            test('Should be declared', function () {
                $sut = new NotaFiscal;
                expect($sut)->toHaveProperty('infNFe');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(NotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('infNFe');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(NotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('infNFe');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        });

        describe('$Signature', function () {
            test('Should be declared', function () {
                $sut = new NotaFiscal;
                expect($sut)->toHaveProperty('Signature');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(NotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('Signature');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(NotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('Signature');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        })->skip();
    });

    describe('methods', function () {
        describe('validateTagAttributes', function () {
            test('Should fail if an attribute is provided', function () {
                $xmlString = '<NFe attribute="value"><infNFe></infNFe><Signature></Signature></NFe>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $targetClass = new NotaFiscal;
                $sut = new ReflectionMethod($targetClass, 'validateTagAttributes');
                $sutResponse = $sut->invoke($targetClass, $xmlElement);
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () {
            test('Should succeed if all required tags is provided', function () {
                $xmlString = '<NFe><infNFe></infNFe><Signature></Signature></NFe>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $targetClass = new NotaFiscal;
                $sut = new ReflectionMethod($targetClass, 'validateTagElements');
                $sutResponse = $sut->invoke($targetClass, $xmlElement);
                expect($sutResponse->isSuccess())->toBeTrue();
            });

            test('Should fail if infNFe tag isnt provided', function () {
                $xmlString = '<NFe><Signature></Signature></NFe>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $targetClass = new NotaFiscal;
                $sut = new ReflectionMethod($targetClass, 'validateTagElements');
                $sutResponse = $sut->invoke($targetClass, $xmlElement);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if Signature tag isnt provided', function () {
                $xmlString = '<NFe><infNFe></infNFe></NFe>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $targetClass = new NotaFiscal;
                $sut = new ReflectionMethod($targetClass, 'validateTagElements');
                $sutResponse = $sut->invoke($targetClass, $xmlElement);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if unallowed tag is provided', function () {
                $xmlString = '<NFe><unallowed></unallowed><infNFe></infNFe><Signature></Signature></NFe>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $targetClass = new NotaFiscal;
                $sut = new ReflectionMethod($targetClass, 'validateTagElements');
                $sutResponse = $sut->invoke($targetClass, $xmlElement);
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should fail if a value is provided', function () {
                $xmlString = '<dest>value</dest>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $targetClass = new NotaFiscal;
                $sut = new ReflectionMethod($targetClass, 'validateTagValue');
                $sutResponse = $sut->invoke($targetClass, $xmlElement);
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });
    });
});
