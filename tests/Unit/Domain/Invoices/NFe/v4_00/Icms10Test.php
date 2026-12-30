<?php

declare(strict_types=1);

use BradiApi\Domain\Common\Protocols\ApiError;
use BradiApi\Domain\Invoices\NFe\v4_00\Icms10;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('Icms10', function () {
    test('Should succeed if Icms10 is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00';
        $candidateClass = $nameSpace . '\\Icms10';
        expect(class_exists($candidateClass))->toBeTrue();
    });

    test('Should succeed if Icms10 extends DFeElement', function () {
        $icms10 = new Icms10;
        expect(is_subclass_of($icms10, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                expect(Icms10::FIELD_NAME)->toBe('ICMS10');
            });
        });

        describe('CHILD_ELEMENTS_ON_SEQUENCE', function () {
            test('Should be set with all allowed children in order', function () {
                expect(Icms10::CHILD_ELEMENTS_ON_SEQUENCE)->toBe([
                    'orig',
                    'CST',
                    'modBC',
                    'vBC',
                    'pICMS',
                    'vICMS',
                    'vBCFCP',
                    'pFCP',
                    'vFCP',
                    'modBCST',
                    'pMVAST',
                    'pRedBCST',
                    'vBCST',
                    'pICMSST',
                    'vICMSST',
                    'vBCFCPST',
                    'pFCPST',
                    'vFCPST',
                ]);
            });
        });

        describe('$orig', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('orig');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('orig');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$CST', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('CST');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('CST');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$modBC', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('modBC');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('modBC');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$vBC', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('vBC');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('vBC');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$pICMS', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('pICMS');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('pICMS');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$vICMS', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('vICMS');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('vICMS');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$vBCFCP', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('vBCFCP');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('vBCFCP');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$pFCP', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('pFCP');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('pFCP');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$vFCP', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('vFCP');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('vFCP');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$modBCST', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('modBCST');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('modBCST');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$pMVAST', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('pMVAST');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('pMVAST');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$pRedBCST', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('pRedBCST');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('pRedBCST');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$vBCST', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('vBCST');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('vBCST');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$pICMSST', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('pICMSST');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('pICMSST');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$vICMSST', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('vICMSST');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('vICMSST');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$vBCFCPST', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('vBCFCPST');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('vBCFCPST');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$pFCPST', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('pFCPST');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('pFCPST');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();

        describe('$vFCPST', function () {
            test('Should be declared', function () {
                $icms10 = new Icms10;
                expect($icms10)->toHaveProperty('vFCPST');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(Icms10::class);
                $reflectedProperty = $reflection->getProperty('vFCPST');
                $propertyType = $reflectedProperty->getType();
                expect(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue();
            });
        })->skip();
    });

    describe('methods', function () {
        describe('validateTagAttributes', function () {
            test('Should fail if an attribute is provided', function () {
                $xmlString = '<ICMS10 attribute="value"></ICMS10>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $icms10 = new Icms10;
                $method = new ReflectionMethod($icms10, 'validateTagAttributes');
                $validationResult = $method->invoke($icms10, $xmlElement);
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () {
            test('Should succeed if all required tags is provided', function () {
                $xmlString = '<ICMS10><orig></orig><CST></CST><modBC></modBC><vBC></vBC><pICMS></pICMS><vICMS></vICMS><vBCFCP></vBCFCP><pFCP></pFCP><vFCP></vFCP><modBCST></modBCST><vBCST></vBCST><pICMSST></pICMSST><vICMSST></vICMSST><vBCFCPST></vBCFCPST><pFCPST></pFCPST><vFCPST></vFCPST></ICMS10>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $icms10 = new Icms10;
                $method = new ReflectionMethod($icms10, 'validateTagElements');
                $validationResult = $method->invoke($icms10, $xmlElement);
                expect($validationResult->isSuccess())->toBeTrue();
            });

            test('Should succeed if all tags is provided', function () {
                $xmlString = '<ICMS10><orig></orig><CST></CST><modBC></modBC><vBC></vBC><pICMS></pICMS><vICMS></vICMS><vBCFCP></vBCFCP><pFCP></pFCP><vFCP></vFCP><modBCST></modBCST><pMVAST></pMVAST><pRedBCST></pRedBCST><vBCST></vBCST><pICMSST></pICMSST><vICMSST></vICMSST><vBCFCPST></vBCFCPST><pFCPST></pFCPST><vFCPST></vFCPST></ICMS10>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $icms10 = new Icms10;
                $method = new ReflectionMethod($icms10, 'validateTagElements');
                $validationResult = $method->invoke($icms10, $xmlElement);
                expect($validationResult->isSuccess())->toBeTrue();
            });

            test('Should fail if orig tag isnt provided', function () {
                $xmlString = '<ICMS10><CST></CST><modBC></modBC><vBC></vBC><pICMS></pICMS><vICMS></vICMS><vBCFCP></vBCFCP><pFCP></pFCP><vFCP></vFCP><modBCST></modBCST><vBCST></vBCST><pICMSST></pICMSST><vICMSST></vICMSST><vBCFCPST></vBCFCPST><pFCPST></pFCPST><vFCPST></vFCPST></ICMS10>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $icms10 = new Icms10;
                $method = new ReflectionMethod($icms10, 'validateTagElements');
                $validationResult = $method->invoke($icms10, $xmlElement);
                expect($validationResult->isFailure())->toBeTrue();
            });

            test('Should fail if an unallowed tag is provided', function () {
                $xmlString = '<ICMS10><unallowed></unallowed><orig></orig><CST></CST><modBC></modBC><vBC></vBC><pICMS></pICMS><vICMS></vICMS><vBCFCP></vBCFCP><pFCP></pFCP><vFCP></vFCP><modBCST></modBCST><vBCST></vBCST><pICMSST></pICMSST><vICMSST></vICMSST><vBCFCPST></vBCFCPST><pFCPST></pFCPST><vFCPST></vFCPST></ICMS10>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $icms10 = new Icms10;
                $method = new ReflectionMethod($icms10, 'validateTagElements');
                $validationResult = $method->invoke($icms10, $xmlElement);
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should fail if a value is provided', function () {
                $xmlString = '<ICMS10>value</ICMS10>';
                $xmlElement = new Element;
                $xmlElement->parse($xmlString);
                $icms10 = new Icms10;
                $method = new ReflectionMethod($icms10, 'validateTagValue');
                $validationResult = $method->invoke($icms10, $xmlElement);
                expect($validationResult->isFailure())->toBeTrue();
                expect($validationResult->getError())->toBeInstanceOf(ApiError::class);
            });
        });
    });
});
