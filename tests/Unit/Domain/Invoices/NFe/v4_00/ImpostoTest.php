<?php

declare(strict_types=1);

use BradiApi\Domain\Common\Protocols\ApiError;
use BradiApi\Domain\Invoices\NFe\v4_00\Imposto;
use BradiApi\Domain\Invoices\Templates\DFeElement;

describe('Imposto', function () {
    test('Should succeed if class is declared', function () {
        $namespace = 'BradiApi\Domain\Invoices\NFe\v4_00';
        $sut = $namespace . '\\Imposto';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if Imposto extends DFeElement', function () {
        $sut = new Imposto;
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $sut = new Imposto;
                expect($sut::FIELD_NAME)->toBe('imposto');
            });
        });

        describe('CHILD_ELEMENTS_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $sut = new Imposto;
                expect($sut::CHILD_ELEMENTS_ON_SEQUENCE)->toBe([
                    'vTotTrib',
                    'ICMS',
                    'ICMSUFDest',
                    'IPI',
                    'II',
                    'PIS',
                    'PISST',
                    'COFINS',
                    'COFINSST',
                    'ISSQN',
                ]);
            });
        });

        describe('$ICMS', function () {
            test('Should be declared', function () {
                $sut = new Imposto;
                expect($sut)->toHaveProperty('ICMS');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('ICMS');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('ICMS');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        });

        describe('$vTotTrib', function () {
            test('Should be declared', function () {
                $sut = new Imposto;
                expect($sut)->toHaveProperty('vTotTrib');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('vTotTrib');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('vTotTrib');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$ICMSUFDest', function () {
            test('Should be declared', function () {
                $sut = new Imposto;
                expect($sut)->toHaveProperty('ICMSUFDest');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('ICMSUFDest');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('ICMSUFDest');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$IPI', function () {
            test('Should be declared', function () {
                $sut = new Imposto;
                expect($sut)->toHaveProperty('IPI');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('IPI');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('IPI');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$II', function () {
            test('Should be declared', function () {
                $sut = new Imposto;
                expect($sut)->toHaveProperty('II');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('II');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('II');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$PIS', function () {
            test('Should be declared', function () {
                $sut = new Imposto;
                expect($sut)->toHaveProperty('PIS');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('PIS');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('PIS');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$PISST', function () {
            test('Should be declared', function () {
                $sut = new Imposto;
                expect($sut)->toHaveProperty('PISST');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('PISST');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('PISST');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$COFINS', function () {
            test('Should be declared', function () {
                $sut = new Imposto;
                expect($sut)->toHaveProperty('COFINS');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('COFINS');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('COFINS');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$COFINSST', function () {
            test('Should be declared', function () {
                $sut = new Imposto;
                expect($sut)->toHaveProperty('COFINSST');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('COFINSST');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('COFINSST');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$ISSQN', function () {
            test('Should be declared', function () {
                $sut = new Imposto;
                expect($sut)->toHaveProperty('ISSQN');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('ISSQN');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(Imposto::class);
                $reflectedProperty = $reflection->getProperty('ISSQN');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();
    });

    describe('methods', function () {
        describe('validateTagAttributes', function () {
            test('Should fail if an attribute is provided', function () {
                $sutResponse = $this->invokeValidation(
                    Imposto::class,
                    'validateTagAttributes',
                    '<imposto attribute="value"><ICMS></ICMS></imposto>'
                );

                expect($sutResponse->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () {
            test('Should succeed if all required tags is provided', function () {
                $sutResponse = $this->invokeValidation(
                    Imposto::class,
                    'validateTagElements',
                    '<imposto><ICMS></ICMS></imposto>'
                );

                expect($sutResponse->isSuccess())->toBeTrue();
            });

            test('Should succeed if all tags is provided', function () {
                $sutResponse = $this->invokeValidation(
                    Imposto::class,
                    'validateTagElements',
                    '<imposto><vTotTrib/><ICMS/><ICMSUFDest/><IPI/><II/><PIS/><PISST/><COFINS/><COFINSST/><ISSQN/></imposto>'
                );

                expect($sutResponse->isSuccess())->toBeTrue();
            });

            test('Should fail if ICMS tag isnt provided', function () {
                $sutResponse = $this->invokeValidation(
                    Imposto::class,
                    'validateTagElements',
                    '<imposto></imposto>'
                );

                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if an unallowed tag is provided', function () {
                $sutResponse = $this->invokeValidation(
                    Imposto::class,
                    'validateTagElements',
                    '<imposto><unallowed></unallowed><ICMS></ICMS></imposto>'
                );

                expect($sutResponse->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should fail if a value is provided', function () {
                $sutResponse = $this->invokeValidation(
                    Imposto::class,
                    'validateTagValue',
                    '<imposto>value</imposto>'
                );

                expect($sutResponse->isFailure())->toBeTrue();
                expect($sutResponse->getError())->toBeInstanceOf(ApiError::class);
            });
        });
    });
});
