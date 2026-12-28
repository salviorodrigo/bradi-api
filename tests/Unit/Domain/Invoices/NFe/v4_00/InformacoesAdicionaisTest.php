<?php

declare(strict_types=1);

use BradiApi\Domain\Invoices\NFe\v4_00\InformacoesAdicionais;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('InformacoesAdicionais', function () {
    test('Should succeed if InformacoesAdicionais is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00';
        $sut = $nameSpace . '\\InformacoesAdicionais';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if InformacoesAdicionais extends DFeElement', function () {
        $sut = new InformacoesAdicionais;
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(InformacoesAdicionais::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('infAdic');
            });
        });

        describe('CHILD_ELEMENTS_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(InformacoesAdicionais::class);
                $reflectedProperty = $reflection->getConstant('CHILD_ELEMENTS_ON_SEQUENCE');
                expect($reflectedProperty)->toBe(['infAdFisco', 'infCpl', 'obsCont', 'obsFisco', 'procRef']);
            });
        });

        describe('CHILD_ATTRIBUTES_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(InformacoesAdicionais::class);
                $reflectedProperty = $reflection->getConstant('CHILD_ATTRIBUTES_ON_SEQUENCE');
                expect($reflectedProperty)->toBe([]);
            });
        });

        describe('$infAdFisco', function () {
            test('Should be declared', function () {
                $sut = new InformacoesAdicionais;
                expect($sut)->toHaveProperty('infAdFisco');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesAdicionais::class);
                $reflectedProperty = $reflection->getProperty('infAdFisco');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesAdicionais::class);
                $reflectedProperty = $reflection->getProperty('infAdFisco');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$infCpl', function () {
            test('Should be declared', function () {
                $sut = new InformacoesAdicionais;
                expect($sut)->toHaveProperty('infCpl');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesAdicionais::class);
                $reflectedProperty = $reflection->getProperty('infCpl');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesAdicionais::class);
                $reflectedProperty = $reflection->getProperty('infCpl');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$obsCont', function () {
            test('Should be declared', function () {
                $sut = new InformacoesAdicionais;
                expect($sut)->toHaveProperty('obsCont');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesAdicionais::class);
                $reflectedProperty = $reflection->getProperty('obsCont');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesAdicionais::class);
                $reflectedProperty = $reflection->getProperty('obsCont');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$obsFisco', function () {
            test('Should be declared', function () {
                $sut = new InformacoesAdicionais;
                expect($sut)->toHaveProperty('obsFisco');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesAdicionais::class);
                $reflectedProperty = $reflection->getProperty('obsFisco');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesAdicionais::class);
                $reflectedProperty = $reflection->getProperty('obsFisco');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$procRef', function () {
            test('Should be declared', function () {
                $sut = new InformacoesAdicionais;
                expect($sut)->toHaveProperty('procRef');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesAdicionais::class);
                $reflectedProperty = $reflection->getProperty('procRef');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesAdicionais::class);
                $reflectedProperty = $reflection->getProperty('procRef');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();
    });

    $buildElement = function (string $xmlString): Element {
        $element = new Element;
        $element->parse($xmlString);

        return $element;
    };

    $invokeValidation = function (string $methodName, string $xmlString) use ($buildElement) {
        $additionalInfo = new InformacoesAdicionais;
        $validationMethod = new ReflectionMethod($additionalInfo, $methodName);

        return $validationMethod->invoke($additionalInfo, $buildElement($xmlString));
    };

    describe('methods', function () use ($invokeValidation) {
        describe('validateTagAttributes', function () use ($invokeValidation) {
            test('Should fail if an attribute is provided', function () use ($invokeValidation) {
                $validationResult = $invokeValidation('validateTagAttributes', '<infAdic attribute="value"></infAdic>');
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () use ($invokeValidation) {
            test('Should succeed if all available tags are provided', function () use ($invokeValidation) {
                $validationResult = $invokeValidation(
                    'validateTagElements',
                    '<infAdic><infAdFisco/><infCpl/><obsCont/><obsFisco/><procRef/></infAdic>'
                );
                expect($validationResult->isFailure())->toBeFalse();
            });

            test('Should fail if a not allowed tag is provided', function () use ($invokeValidation) {
                $validationResult = $invokeValidation(
                    'validateTagElements',
                    '<infAdic><infAdFisco/><infCpl/><obsCont/><obsFisco/><procRef/><unallowed/></infAdic>'
                );
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () use ($invokeValidation) {
            test('Should fail if a value is provided', function () use ($invokeValidation) {
                $validationResult = $invokeValidation('validateTagValue', '<infAdic>value</infAdic>');
                expect($validationResult->isFailure())->toBeTrue();
            });
        });
    });
});
