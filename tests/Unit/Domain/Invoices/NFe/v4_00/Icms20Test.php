<?php

declare(strict_types=1);

use BradiApi\Domain\Common\Protocols\ApiError;
use BradiApi\Domain\Invoices\NFe\v4_00\Icms20;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('Icms20', function () {
    test('Should succeed if Icms20 is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00';
        $candidateClass = $nameSpace . '\\Icms20';
        expect(class_exists($candidateClass))->toBeTrue();
    });

    test('Should succeed if Icms20 extends DFeElement', function () {
        $icms20 = new Icms20;
        expect(is_subclass_of($icms20, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                expect(Icms20::FIELD_NAME)->toBe('ICMS20');
            });
        });

        describe('CHILD_ELEMENTS_ON_SEQUENCE', function () {
            test('Should be set with all allowed children in order', function () {
                expect(Icms20::CHILD_ELEMENTS_ON_SEQUENCE)->toBe([
                    'orig',
                    'CST',
                    'modBC',
                    'pRedBC',
                    'vBC',
                    'pICMS',
                    'vICMS',
                    'vBCFCP',
                    'pFCP',
                    'vFCP',
                    'vICMSDeson',
                    'motDesICMS',
                ]);
            });
        });

        describe('$orig', function () {
            test('Should be declared', function () {
                $icms20 = new Icms20;
                expect($icms20)->toHaveProperty('orig');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms20::class);
                $reflectedProperty = $reflection->getProperty('orig');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$CST', function () {
            test('Should be declared', function () {
                $icms20 = new Icms20;
                expect($icms20)->toHaveProperty('CST');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms20::class);
                $reflectedProperty = $reflection->getProperty('CST');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$modBC', function () {
            test('Should be declared', function () {
                $icms20 = new Icms20;
                expect($icms20)->toHaveProperty('modBC');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms20::class);
                $reflectedProperty = $reflection->getProperty('modBC');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$pRedBC', function () {
            test('Should be declared', function () {
                $icms20 = new Icms20;
                expect($icms20)->toHaveProperty('pRedBC');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms20::class);
                $reflectedProperty = $reflection->getProperty('pRedBC');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$vBC', function () {
            test('Should be declared', function () {
                $icms20 = new Icms20;
                expect($icms20)->toHaveProperty('vBC');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms20::class);
                $reflectedProperty = $reflection->getProperty('vBC');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$pICMS', function () {
            test('Should be declared', function () {
                $icms20 = new Icms20;
                expect($icms20)->toHaveProperty('pICMS');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms20::class);
                $reflectedProperty = $reflection->getProperty('pICMS');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$vICMS', function () {
            test('Should be declared', function () {
                $icms20 = new Icms20;
                expect($icms20)->toHaveProperty('vICMS');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms20::class);
                $reflectedProperty = $reflection->getProperty('vICMS');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$vBCFCP', function () {
            test('Should be declared', function () {
                $icms20 = new Icms20;
                expect($icms20)->toHaveProperty('vBCFCP');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms20::class);
                $reflectedProperty = $reflection->getProperty('vBCFCP');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$pFCP', function () {
            test('Should be declared', function () {
                $icms20 = new Icms20;
                expect($icms20)->toHaveProperty('pFCP');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms20::class);
                $reflectedProperty = $reflection->getProperty('pFCP');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$vFCP', function () {
            test('Should be declared', function () {
                $icms20 = new Icms20;
                expect($icms20)->toHaveProperty('vFCP');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms20::class);
                $reflectedProperty = $reflection->getProperty('vFCP');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$vICMSDeson', function () {
            test('Should be declared', function () {
                $icms20 = new Icms20;
                expect($icms20)->toHaveProperty('vICMSDeson');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms20::class);
                $reflectedProperty = $reflection->getProperty('vICMSDeson');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$motDesICMS', function () {
            test('Should be declared', function () {
                $icms20 = new Icms20;
                expect($icms20)->toHaveProperty('motDesICMS');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms20::class);
                $reflectedProperty = $reflection->getProperty('motDesICMS');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();
    });

    describe('methods', function () {
        describe('validateTagAttributes', function () {
            test('Should fail if an attribute is provided', function () {
                $xmlString = '<ICMS20 attribute="value"></ICMS20>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $icms20 = new Icms20;
                $method = new ReflectionMethod($icms20, 'validateTagAttributes');
                $validationResult = $method->invoke($icms20, $xmlElement);
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () {
            test('Should succeed if all required tags is provided', function () {
                $xmlString = '<ICMS20><orig></orig><CST></CST><modBC></modBC><pRedBC></pRedBC><vBC></vBC><pICMS></pICMS><vICMS></vICMS></ICMS20>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $icms20 = new Icms20;
                $method = new ReflectionMethod($icms20, 'validateTagElements');
                $validationResult = $method->invoke($icms20, $xmlElement);
                expect($validationResult->isSuccess())->toBeTrue();
            });

            test('Should succeed if all tags is provided', function () {
                $xmlString = '<ICMS20><orig></orig><CST></CST><modBC></modBC><pRedBC></pRedBC><vBC></vBC><pICMS></pICMS><vICMS></vICMS><vBCFCP></vBCFCP><pFCP></pFCP><vFCP></vFCP><vICMSDeson></vICMSDeson><motDesICMS></motDesICMS></ICMS20>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $icms20 = new Icms20;
                $method = new ReflectionMethod($icms20, 'validateTagElements');
                $validationResult = $method->invoke($icms20, $xmlElement);
                expect($validationResult->isSuccess())->toBeTrue();
            });

            test('Should fail if pRedBC tag isnt provided', function () {
                $xmlString = '<ICMS20><orig></orig><CST></CST><modBC></modBC><vBC></vBC><pICMS></pICMS><vICMS></vICMS></ICMS20>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $icms20 = new Icms20;
                $method = new ReflectionMethod($icms20, 'validateTagElements');
                $validationResult = $method->invoke($icms20, $xmlElement);
                expect($validationResult->isFailure())->toBeTrue();
            });

            test('Should fail if an unallowed tag is provided', function () {
                $xmlString = '<ICMS20><unallowed></unallowed><orig></orig><CST></CST><modBC></modBC><pRedBC></pRedBC><vBC></vBC><pICMS></pICMS><vICMS></vICMS></ICMS20>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $icms20 = new Icms20;
                $method = new ReflectionMethod($icms20, 'validateTagElements');
                $validationResult = $method->invoke($icms20, $xmlElement);
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should fail if a value is provided', function () {
                $xmlString = '<ICMS20>value</ICMS20>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $icms20 = new Icms20;
                $method = new ReflectionMethod($icms20, 'validateTagValue');
                $validationResult = $method->invoke($icms20, $xmlElement);
                expect($validationResult->isFailure())->toBeTrue();
                expect($validationResult->getError())->toBeInstanceOf(ApiError::class);
            });
        });
    });
});
