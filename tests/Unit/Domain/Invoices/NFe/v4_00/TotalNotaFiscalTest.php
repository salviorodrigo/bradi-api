<?php

declare(strict_types=1);

use BradiApi\Domain\Common\Protocols\ApiError;
use BradiApi\Domain\Invoices\NFe\v4_00\TotalNotaFiscal;
use BradiApi\Domain\Invoices\Templates\DFeElement;

describe('TotalNotaFiscal', function () {
    test('Should succeed if TotalNotaFiscal is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00';
        $sut = $nameSpace . '\\TotalNotaFiscal';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if TotalNotaFiscal extends DFeElement', function () {
        $sut = new TotalNotaFiscal;
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $sut = new TotalNotaFiscal;
                expect($sut::FIELD_NAME)->toBe('total');
            });
        });

        describe('CHILD_ELEMENTS_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $sut = new TotalNotaFiscal;
                expect($sut::CHILD_ELEMENTS_ON_SEQUENCE)->toBe(['ICMSTot', 'ISSQNtot', 'retTrib']);
            });
        });

        describe('$ICMSTot', function () {
            test('Should be declared', function () {
                $sut = new TotalNotaFiscal;
                expect($sut)->toHaveProperty('ICMSTot');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(TotalNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('ICMSTot');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(TotalNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('ICMSTot');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        });

        describe('$ISSQNtot', function () {
            test('Should be declared', function () {
                $sut = new TotalNotaFiscal;
                expect($sut)->toHaveProperty('ISSQNtot');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(TotalNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('ISSQNtot');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(TotalNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('ISSQNtot');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$retTrib', function () {
            test('Should be declared', function () {
                $sut = new TotalNotaFiscal;
                expect($sut)->toHaveProperty('retTrib');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(TotalNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('retTrib');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(TotalNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('retTrib');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();
    });

    describe('methods', function () {
        describe('validateTagAttributes', function () {
            test('Should fail if an attribute is provided', function () {
                $sutResponse = $this->invokeValidation(
                    TotalNotaFiscal::class,
                    'validateTagAttributes',
                    '<total attribute="value"/>'
                );
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () {
            test('Should succeed if all required tags are provided', function () {
                $sutResponse = $this->invokeValidation(
                    TotalNotaFiscal::class,
                    'validateTagElements',
                    '<total><ICMSTot/></total>'
                );
                expect($sutResponse->isSuccess())->toBeTrue();
            });

            test('Should succeed if all tags is provided', function () {
                $sutResponse = $this->invokeValidation(
                    TotalNotaFiscal::class,
                    'validateTagElements',
                    '<total><ICMSTot/><ISSQNtot/><retTrib/></total>'
                );
                expect($sutResponse->isSuccess())->toBeTrue();
            });

            test('Should fail if an ICMSTot tag isn\'t provided', function () {
                $sutResponse = $this->invokeValidation(
                    TotalNotaFiscal::class,
                    'validateTagElements',
                    '<total><ISSQNtot/><retTrib/></total>'
                );
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if an unallowed tag is provided', function () {
                $sutResponse = $this->invokeValidation(
                    TotalNotaFiscal::class,
                    'validateTagElements',
                    '<total><unallowedTag/><ICMSTot/><ISSQNtot/><retTrib/></total>'
                );
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should fail if a value is provided', function () {
                $sutResponse = $this->invokeValidation(
                    TotalNotaFiscal::class,
                    'validateTagValue',
                    '<total>value</total>'
                );
                expect($sutResponse->isFailure())->toBeTrue();
                expect($sutResponse->getError())->toBeInstanceOf(ApiError::class);
            });
        });
    });
});
