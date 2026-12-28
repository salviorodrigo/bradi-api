<?php

declare(strict_types=1);

use BradiApi\Domain\Xml\ValueObjects\Attribute;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('Attribute', function () {
    test('Should be declared', function () {
        $namespace = 'BradiApi\Domain\Xml\ValueObjects';
        $attributeClass = $namespace . '\\Attribute';

        expect(class_exists($attributeClass))->toBeTrue();
    });

    describe('properties', function () {
        describe('$name', function () {
            test('Should be declared', function () {
                $sut = new Attribute('id', '123');
                expect($sut)->toHaveProperty('name');
            });

            test('Should have string type', function () {
                $reflection = new ReflectionClass(Attribute::class);
                $nameType = $reflection->getProperty('name')->getType();

                expect($nameType->getName())->toBe('string');
            });

            test('Should not allow null', function () {
                $reflection = new ReflectionClass(Attribute::class);
                $nameType = $reflection->getProperty('name')->getType();

                expect($nameType->allowsNull())->toBeFalse();
            });

            test('Should be a promoted readonly property', function () {
                $reflection = new ReflectionClass(Attribute::class);
                $nameProperty = $reflection->getProperty('name');

                expect($nameProperty->isPromoted())->toBeTrue()
                    ->and($nameProperty->isReadOnly())->toBeTrue();
            });
        });

        describe('$value', function () {
            test('Should be declared', function () {
                $sut = new Attribute('id', '123');
                expect($sut)->toHaveProperty('value');
            });

            test('Should have string type', function () {
                $reflection = new ReflectionClass(Attribute::class);
                $valueType = $reflection->getProperty('value')->getType();

                expect($valueType->getName())->toBe('string');
            });

            test('Should allow null', function () {
                $reflection = new ReflectionClass(Attribute::class);
                $valueType = $reflection->getProperty('value')->getType();

                expect($valueType->allowsNull())->toBeTrue();
            });

            test('Should be mutable', function () {
                $reflection = new ReflectionClass(Attribute::class);
                $valueProperty = $reflection->getProperty('value');

                expect($valueProperty->isReadOnly())->toBeFalse();
            });

            test('Should be a promoted property', function () {
                $reflection = new ReflectionClass(Attribute::class);
                $valueProperty = $reflection->getProperty('value');

                expect($valueProperty->isPromoted())->toBeTrue();
            });
        });
    });

    describe('methods', function () {
        describe('__construct()', function () {
            test('Should require both arguments', function () {
                $reflection = new ReflectionClass(Attribute::class);
                $parameters = $reflection->getConstructor()->getParameters();

                expect($parameters)->toHaveCount(2)
                    ->and($parameters[0]->getName())->toBe('name')
                    ->and($parameters[0]->isOptional())->toBeFalse()
                    ->and($parameters[1]->getName())->toBe('value')
                    ->and($parameters[1]->isOptional())->toBeFalse();
            });

            test('Should accept an empty value', function () {
                $sut = new Attribute('id', '');

                expect($sut->value)->toBe('');
            });
        });

        describe('registerIn()', function () {
            test('Should initialize attributes collection when it is missing', function () {
                $element = new Element;
                $element->name = 'root';
                unset($element->attributes);

                $sut = new Attribute('id', '10');
                $sut->registerIn($element);

                expect(isset($element->attributes))->toBeTrue()
                    ->and($element->attributes->count())->toBe(1)
                    ->and($element->id)->toBe($sut);
            });
        });

        describe('detachFrom()', function () {
            test('Should throw when attributes collection does not exist', function () {
                $element = new Element;
                $element->name = 'root';
                unset($element->attributes);

                $sut = new Attribute('id', '10');

                expect(fn () => $sut->detachFrom($element))
                    ->toThrow(InvalidArgumentException::class, 'Attribute collection does not exist.');
            });

            test('Should throw when attribute name is not set in the collection', function () {
                $element = new Element;
                $element->name = 'root';
                $sut = new Attribute('id', '10');

                expect(fn () => $sut->detachFrom($element))
                    ->toThrow(InvalidArgumentException::class, 'Attribute is not set in the attributes collection.');
            });

            test('Should throw when attribute instance is not present in the collection', function () {
                $element = new Element;
                $element->name = 'root';
                $existing = new Attribute('id', '10');
                $element->add($existing);

                $sut = new Attribute('id', '10');

                expect(fn () => $sut->detachFrom($element))
                    ->toThrow(InvalidArgumentException::class, 'Attribute is not present in the attributes collection.');
            });
        });

        describe('__toString()', function () {
            describe('plain values', function () {
                test('Should serialize attribute name and value', function () {
                    $sut = new Attribute('id', '123');

                    expect((string) $sut)->toBe('id="123"');
                });

                test('Should not render the parent tag name', function () {
                    $sut = new Attribute('id', '123');

                    expect((string) $sut)->not->toContain('item');
                });

                test('Should serialize an empty value as an empty string', function () {
                    $sut = new Attribute('id', '');

                    expect((string) $sut)->toBe('');
                });

                test('Should keep a zero value instead of treating it as empty', function () {
                    $sut = new Attribute('indPag', '0');

                    expect((string) $sut)->toBe('indPag="0"');
                });

                test('Should keep a decimal value untouched', function () {
                    $sut = new Attribute('versao', '4.00');

                    expect((string) $sut)->toBe('versao="4.00"');
                });

                test('Should preserve non-ASCII characters', function () {
                    $sut = new Attribute('xNome', 'José Ção');

                    expect((string) $sut)->toBe('xNome="José Ção"');
                });
            });

            describe('special characters', function () {
                test('Should not escape ampersand in value', function () {
                    $sut = new Attribute('ref', 'A&B');

                    expect((string) $sut)->toBe('ref="A&B"');
                });

                test('Should not escape less-than and greater-than in value', function () {
                    $sut = new Attribute('expr', '5 < 7 > 3');

                    expect((string) $sut)->toBe('expr="5 < 7 > 3"');
                });

                test('Should not escape single and double quotes in value', function () {
                    $sut = new Attribute('message', 'it\'s "ok"');

                    expect((string) $sut)->toBe('message="it\'s "ok""');
                });

                test('Should keep an already escaped value unchanged', function () {
                    $sut = new Attribute('ref', 'A&amp;B');

                    expect((string) $sut)->toBe('ref="A&amp;B"');
                });

                test('Should keep every special character verbatim', function () {
                    $sut = new Attribute('mix', 'a&b<c>d"e\'f');

                    expect((string) $sut)->toBe('mix="a&b<c>d"e\'f"');
                });
            });
        });
    });
});
