<?php

declare(strict_types=1);

use BradiApi\Domain\Invoices\NFe\v4_00\InformacoesNotaFiscal;
use BradiApi\Domain\Invoices\Templates\DFeAttribute;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Templates\DFeElementCollection;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('InformacoesNotaFiscal', function () {
    test('Should succeed if InformacoesNotaFiscal is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00';
        $sut = $nameSpace . '\\InformacoesNotaFiscal';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if InformacoesNotaFiscal extends DFeElement', function () {
        $sut = new InformacoesNotaFiscal;
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('infNFe');
            });
        });

        describe('CHILD_ELEMENTS_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getConstant('CHILD_ELEMENTS_ON_SEQUENCE');
                expect($reflectedProperty)->toBe(['ide', 'emit', 'avulsa', 'dest', 'retirada', 'entrega', 'autXML', 'det', 'total', 'transp', 'cobr', 'pag', 'infIntermed', 'infAdic', 'exporta', 'compra', 'cana', 'infRespTec']);
            });
        });

        describe('CHILD_ATTRIBUTES_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getConstant('CHILD_ATTRIBUTES_ON_SEQUENCE');
                expect($reflectedProperty)->toBe(['versao', 'Id']);
            });
        });

        describe('$versao', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('versao');
            });

            test('Should be a subclass of DFeAttribute::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('versao');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeAttribute::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('versao');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        });

        describe('$ide', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('ide');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('ide');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('ide');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        });

        describe('$emit', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('emit');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('emit');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('emit');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        });

        describe('$avulsa', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('avulsa');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('avulsa');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('avulsa');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$dest', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('dest');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('dest');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('dest');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        });

        describe('$retirada', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('retirada');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('retirada');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('retirada');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$entrega', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('entrega');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('entrega');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('entrega');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$autXMLCollection', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('autXMLCollection');
            });

            test('Should be a subclass of DFeElementCollection::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('autXMLCollection');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElementCollection::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('autXMLCollection');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        })->skip();

        describe('$detCollection', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('detCollection');
            });

            test('Should be a subclass of DFeElementCollection::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('detCollection');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElementCollection::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('detCollection');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        });

        describe('$total', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('total');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('total');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('total');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        });

        describe('$transp', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('transp');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('transp');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('transp');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        });

        describe('$cobr', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('cobr');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('cobr');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('cobr');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$pag', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('pag');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('pag');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('pag');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        });

        describe('$infIntermed', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('infIntermed');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('infIntermed');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('infIntermed');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$infAdic', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('infAdic');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('infAdic');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('infAdic');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$exporta', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('exporta');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('exporta');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('exporta');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$compra', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('compra');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('compra');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be optional', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('compra');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeTrue();
            });
        })->skip();

        describe('$cana', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('cana');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('cana');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('cana');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        })->skip();

        describe('$infRespTec', function () {
            test('Should be declared', function () {
                $sut = new InformacoesNotaFiscal;
                expect($sut)->toHaveProperty('infRespTec');
            });

            test('Should be a subclass of DFeElement::class', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('infRespTec');
                $sut = $reflectedProperty->getType();
                expect((is_subclass_of($sut->getName(), DFeElement::class)))->toBeTrue();
            });

            test('Should be required', function () {
                $reflection = new ReflectionClass(InformacoesNotaFiscal::class);
                $reflectedProperty = $reflection->getProperty('infRespTec');
                $sut = $reflectedProperty->getType();
                expect($sut->allowsNull())->toBeFalse();
            });
        })->skip();
    });

    $buildElement = function (string $xmlString): Element {
        $element = new Element;
        $element->parse($xmlString);

        return $element;
    };

    $invokeValidation = function (string $methodName, string $xmlString) use ($buildElement) {
        $invoiceInfo = new InformacoesNotaFiscal;
        $validationMethod = new ReflectionMethod($invoiceInfo, $methodName);

        return $validationMethod->invoke($invoiceInfo, $buildElement($xmlString));
    };

    describe('methods', function () use ($invokeValidation) {
        describe('validateTagAttributes', function () use ($invokeValidation) {
            test('Should succeed if all attributes are provided', function () use ($invokeValidation) {
                $validationResult = $invokeValidation('validateTagAttributes', '<infNFe Id="NFe11260602393780000102550020009487041538119784" versao="4.00"></infNFe>');
                expect($validationResult->isSuccess())->toBeTrue();
            });

            test('Should fail when required or allowed attributes are invalid', function (string $xmlString) use ($invokeValidation) {
                $validationResult = $invokeValidation('validateTagAttributes', $xmlString);
                expect($validationResult->isFailure())->toBeTrue();
            })->with([
                'missing Id' => '<infNFe versao="4.00"></infNFe>',
                'missing versao' => '<infNFe Id="NFe11260602393780000102550020009487041538119784"></infNFe>',
                'not allowed attribute' => '<infNFe Id="NFe11260602393780000102550020009487041538119784" versao="4.00" unallowed="value"></infNFe>',
            ]);
        });

        describe('validateTagElements', function () use ($invokeValidation) {
            $requiredTags = [
                'ide' => '<ide></ide>',
                'emit' => '<emit></emit>',
                'det' => '<det nItem="1"></det>',
                'total' => '<total></total>',
                'transp' => '<transp></transp>',
                'pag' => '<pag></pag>',
            ];

            $buildInfNFeTag = function (array $tagMap): string {
                $tagsXml = implode('', array_values($tagMap));

                return '<infNFe Id="NFe11260602393780000102550020009487041538119784" versao="4.00">' . $tagsXml . '</infNFe>';
            };

            test('Should succeed if all required tags are provided', function () use ($invokeValidation, $requiredTags, $buildInfNFeTag) {
                $validationResult = $invokeValidation('validateTagElements', $buildInfNFeTag($requiredTags));
                expect($validationResult->isFailure())->toBeFalse();
            });

            test('Should succeed if all available tags are provided', function () use ($invokeValidation) {
                $validationResult = $invokeValidation(
                    'validateTagElements',
                    '<infNFe Id="NFe11260602393780000102550020009487041538119784" versao="4.00"><ide></ide><emit></emit><avulsa></avulsa><dest></dest><retirada></retirada><entrega></entrega><autXML></autXML><det nItem="1"></det><total></total><transp></transp><cobr></cobr><pag></pag><infIntermed></infIntermed><infAdic></infAdic><exporta></exporta><compra></compra><cana></cana><infRespTec></infRespTec></infNFe>'
                );
                expect($validationResult->isFailure())->toBeFalse();
            });

            test('Should fail if a required tag is missing', function (string $missingTag) use ($invokeValidation, $requiredTags, $buildInfNFeTag) {
                $tagsWithoutRequiredOne = $requiredTags;
                unset($tagsWithoutRequiredOne[$missingTag]);
                $validationResult = $invokeValidation('validateTagElements', $buildInfNFeTag($tagsWithoutRequiredOne));

                expect($validationResult->isFailure())->toBeTrue();
            })->with([
                'ide',
                'emit',
                'det',
                'total',
                'transp',
                'pag',
            ]);

            test('Should fail if a not allowed tag is provided', function () use ($invokeValidation, $requiredTags, $buildInfNFeTag) {
                $tagMapWithNotAllowedOne = $requiredTags;
                $tagMapWithNotAllowedOne['unallowed'] = '<unallowed/>';
                $validationResult = $invokeValidation('validateTagElements', $buildInfNFeTag($tagMapWithNotAllowedOne));

                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () use ($invokeValidation) {
            test('Should succeed if no value is provided', function () use ($invokeValidation) {
                $validationResult = $invokeValidation('validateTagValue', '<infNFe Id="NFe11260602393780000102550020009487041538119784" versao="4.00"></infNFe>');
                expect($validationResult->isSuccess())->toBeTrue();
            });

            test('Should fail if a value is provided', function () use ($invokeValidation) {
                $validationResult = $invokeValidation('validateTagValue', '<infNFe Id="NFe11260602393780000102550020009487041538119784" versao="4.00">value</infNFe>');
                expect($validationResult->isFailure())->toBeTrue();
            });
        });
    });
});
