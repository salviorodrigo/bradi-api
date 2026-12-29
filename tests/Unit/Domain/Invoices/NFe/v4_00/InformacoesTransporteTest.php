<?php

declare(strict_types=1);

use BradiApi\Domain\Invoices\NFe\v4_00\InformacoesTransporte;
use BradiApi\Domain\Invoices\Templates\DFeElement;

describe('InformacoesTransporte', function () {
    test('Should succeed if InformacoesTransporte is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00';
        $sut = $nameSpace . '\\InformacoesTransporte';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if InformacoesTransporte extends DFeElement', function () {
        $sut = new InformacoesTransporte;
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('transp');
            });
        });

        describe('CHILD_ELEMENTS_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $sut = new InformacoesTransporte;
                expect($sut::CHILD_ELEMENTS_ON_SEQUENCE)->toBe([
                    'modFrete',
                    'transporta',
                    'retTransp',
                    'veicTransp',
                    'reboque',
                    'vagao',
                    'balsa',
                    'vol',
                ]);
            });
        });

        describe('$modFrete', function () {
            test('Should be declared', function () {
                $sut = new InformacoesTransporte;
                expect($sut)->toHaveProperty('modFrete');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('modFrete');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('modFrete');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        });

        describe('$transporta', function () {
            test('Should be declared', function () {
                $sut = new InformacoesTransporte;
                expect($sut)->toHaveProperty('transporta');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('transporta');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('transporta');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$retTransp', function () {
            test('Should be declared', function () {
                $sut = new InformacoesTransporte;
                expect($sut)->toHaveProperty('retTransp');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('retTransp');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('retTransp');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$veicTransp', function () {
            test('Should be declared', function () {
                $sut = new InformacoesTransporte;
                expect($sut)->toHaveProperty('veicTransp');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('veicTransp');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('veicTransp');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$reboque', function () {
            test('Should be declared', function () {
                $sut = new InformacoesTransporte;
                expect($sut)->toHaveProperty('reboque');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('reboque');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('reboque');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$vol', function () {
            test('Should be declared', function () {
                $sut = new InformacoesTransporte;
                expect($sut)->toHaveProperty('vol');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('vol');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('vol');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$vagao', function () {
            test('Should be declared', function () {
                $sut = new InformacoesTransporte;
                expect($sut)->toHaveProperty('vagao');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('vagao');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('vagao');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$balsa', function () {
            test('Should be declared', function () {
                $sut = new InformacoesTransporte;
                expect($sut)->toHaveProperty('balsa');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('balsa');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesTransporte::class);
                $reflectedProperty = $reflection->getProperty('balsa');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();
    });

    describe('methods', function () {
        describe('validateTagAttributes', function () {
            test('Should fail if an attribute is provided', function () {
                $sutResponse = $this->invokeValidation(
                    InformacoesTransporte::class,
                    'validateTagAttributes',
                    '<transp attribute="value"></transp>'
                );
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () {
            test('Should succeed if all required tags are provided', function () {
                $sutResponse = $this->invokeValidation(
                    InformacoesTransporte::class,
                    'validateTagElements',
                    '<transp><modFrete/></transp>'
                );
                expect($sutResponse->isFailure())->toBeFalse();
            });

            test('Should succeed if all available tags are provided', function () {
                $sutResponse = $this->invokeValidation(
                    InformacoesTransporte::class,
                    'validateTagElements',
                    '<transp><modFrete/><transporta/><retTransp/><veicTransp/><reboque/><vagao/><balsa/><vol/></transp>'
                );
                expect($sutResponse->isFailure())->toBeFalse();
            });

            test('Should fail if modFrete tag is missing', function () {
                $sutResponse = $this->invokeValidation(
                    InformacoesTransporte::class,
                    'validateTagElements',
                    '<transp><transporta/><retTransp/><veicTransp/><reboque/><vagao/><balsa/><vol/></transp>'
                );
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if unallowed tag is provided', function () {
                $sutResponse = $this->invokeValidation(
                    InformacoesTransporte::class,
                    'validateTagElements',
                    '<transp><unallowed/><modFrete/><transporta/><retTransp/><veicTransp/><reboque/><vagao/><balsa/><vol/></transp>'
                );
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should fail if a value is provided', function () {
                $sutResponse = $this->invokeValidation(
                    InformacoesTransporte::class,
                    'validateTagValue',
                    '<transp>value</transp>'
                );
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });
    });
});
