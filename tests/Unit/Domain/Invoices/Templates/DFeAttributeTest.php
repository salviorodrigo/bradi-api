<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\Templates\DFeAttribute;
use BradiApi\Domain\Xml\ValueObjects\Attribute;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeAttribute;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeAttributeWithFailingValueValidator;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeAttributeWithoutFieldName;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeAttributeWithRequiredValueValidator;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeGroupWithFailingAttribute;
use BradiApi\Tests\TestCase;

describe('DFeAttribute', function () {
    beforeEach(function () {
        /** @var TestCase $this */
        $this->sut = new FakeDFeAttribute('parentTag');
    });

    test('Should be declared', function () {
        $namespace = 'BradiApi\Domain\Invoices\Templates';
        $attributeClass = $namespace . '\\DFeAttribute';

        expect(class_exists($attributeClass))->toBeTrue();
    });

    test('Should be declared as abstract', function () {
        $classReflection = new ReflectionClass(DFeAttribute::class);

        expect($classReflection->isAbstract())->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should have the correct field name', function () {
                expect(FakeDFeAttribute::FIELD_NAME)->toBe('fakeAttr');
            });
        });

        describe('$fieldURI', function () {
            test('Should have the correct field URI', function () {
                expect($this->sut->fieldURI)->toBe('parentTag.fakeAttr');
            });

            test('Should prefix the whole parent field URI', function () {
                $sut = new FakeDFeAttribute('infNFe.det.prod');

                expect($sut->fieldURI)->toBe('infNFe.det.prod.fakeAttr');
            });

            test('Should be a readonly string', function () {
                $reflection = new ReflectionClass(DFeAttribute::class);
                $fieldUriProperty = $reflection->getProperty('fieldURI');

                expect($fieldUriProperty->getType()->getName())->toBe('string')
                    ->and($fieldUriProperty->isReadOnly())->toBeTrue();
            });
        });

        describe('$value', function () {
            test('Should be declared', function () {
                expect($this->sut)->toHaveProperty('value');
            });

            test('Should be a nullable string', function () {
                $reflection = new ReflectionClass(DFeAttribute::class);
                $valueType = $reflection->getProperty('value')->getType();

                expect($valueType->getName())->toBe('string')
                    ->and($valueType->allowsNull())->toBeTrue();
            });

            test('Should propagate the assigned value to the source attribute', function () {
                $this->sut->value = 'ABC123';

                expect($this->sut->toXML()->value)->toBe('ABC123');
            });

            test('Should propagate a later value to the source attribute', function () {
                $this->sut->value = 'ABC123';
                $this->sut->value = 'XYZ789';

                expect($this->sut->toXML()->value)->toBe('XYZ789');
            });

            test('Should keep the source when the value is zero', function () {
                $this->sut->value = '0';

                expect((string) $this->sut)->toBe('fakeAttr="0"');
            });
        });
    });

    describe('methods', function () {
        describe('__construct()', function () {
            test('Should throw if parent field URI is empty', function () {
                expect(fn () => new FakeDFeAttribute(''))
                    ->toThrow(RuntimeException::class, 'Parent field URI must be provided');
            });

            test('Should throw a RuntimeException when FIELD_NAME is not defined', function () {
                expect(fn () => new FakeDFeAttributeWithoutFieldName('parentTag'))
                    ->toThrow(RuntimeException::class, 'must define a constant "FIELD_NAME"');
            });
        });

        describe('parse()', function () {
            test('Should set value property correctly', function () {
                $attribute = new Attribute('fakeAttr', 'ABC123');

                $this->sut->parse($attribute);

                expect($this->sut->value)->toBe('ABC123');
            });

            test('Should set serialized string correctly', function () {
                $attribute = new Attribute('fakeAttr', 'ABC123');

                $this->sut->parse($attribute);

                expect((string) $this->sut)->toBe((string) $attribute);
            });

            test('Should return a successful Result holding itself', function () {
                $attribute = new Attribute('fakeAttr', 'ABC123');

                $parseResult = $this->sut->parse($attribute);

                expect($parseResult)->toBeInstanceOf(Result::class)
                    ->and($parseResult->isSuccess())->toBeTrue()
                    ->and($parseResult->getData())->toBe($this->sut);
            });

            test('Should return a failure Result when the attribute key does not match', function () {
                $attribute = new Attribute('wrongKey', 'ABC123');

                $parseResult = $this->sut->parse($attribute);

                expect($parseResult)->toBeInstanceOf(Result::class)
                    ->and($parseResult->isFailure())->toBeTrue();
            });

            test('Should return a failure Result when a value validator fails', function () {
                $sut = new FakeDFeAttributeWithFailingValueValidator('parentTag');
                $attribute = new Attribute('fakeAttr', 'ABC123');

                $parseResult = $sut->parse($attribute);

                expect($parseResult->isFailure())->toBeTrue();
            });
        });

        describe('isValid()', function () {
            test('Should return a successful Result for a valid attribute', function () {
                $this->sut->value = 'ABC123';

                $validationResult = $this->sut->isValid();

                expect($validationResult->isSuccess())->toBeTrue()
                    ->and($validationResult->hasValue())->toBeFalse();
            });

            test('Should leave an empty value valid when the concrete class has no required validator', function () {
                $validationResult = $this->sut->isValid();

                expect($validationResult->isSuccess())->toBeTrue();
            });

            test('Should return a failure when a concrete value validator rejects the value', function () {
                $sut = new FakeDFeAttributeWithFailingValueValidator('parentTag');
                $sut->value = 'ABC123';

                $validationResult = $sut->isValid();

                expect($validationResult->isFailure())->toBeTrue()
                    ->and($validationResult->getError()->details[0]->field)->toBe('parentTag.fakeAttr')
                    ->and($validationResult->getError()->details[0]->messages)->toContain('Invalid value.');
            });

            test('Should use the latest value assigned after parsing', function () {
                $attribute = new Attribute('fakeAttr', 'ORIGINAL');
                $this->sut->parse($attribute);
                $this->sut->value = 'CHANGED';

                $this->sut->isValid();

                expect($attribute->value)->toBe('CHANGED');
            });

            test('Should preserve the parsed attribute instance', function () {
                $attribute = new Attribute('fakeAttr', 'ABC123');
                $this->sut->parse($attribute);

                $this->sut->isValid();

                expect($this->sut->toXML())->toBe($attribute);
            });

            test('Should return a failure for empty values when the concrete class requires a value', function (?string $value) {
                $sut = new FakeDFeAttributeWithRequiredValueValidator('parentTag');
                $sut->value = $value;

                $validationResult = $sut->isValid();

                expect($validationResult->isFailure())->toBeTrue()
                    ->and($validationResult->getError()->details[0]->field)->toBe('parentTag.requiredAttr')
                    ->and($validationResult->getError()->details[0]->messages)->toContain('cannot be null.');
            })->with([
                'null' => null,
                'empty string' => '',
                'blank string' => '   ',
            ]);

            test('Should propagate attribute validation failures to the parent DFeElement', function () {
                $sut = new FakeDFeGroupWithFailingAttribute;
                $sut->failingAttribute = new FakeDFeAttributeWithFailingValueValidator($sut->fieldURI);
                $sut->failingAttribute->value = 'ABC123';

                $validationResult = $sut->isValid();

                expect($validationResult->isFailure())->toBeTrue()
                    ->and($validationResult->getError()->details[0]->field)->toBe('FailAttributeGroup.fakeAttr')
                    ->and($validationResult->getError()->details[0]->messages)->toContain('Invalid value.');
            });
        });

        describe('toXML()', function () {
            test('Should return empty attribute when the value was never assigned', function () {
                expect($this->sut->toXML())->toBeInstanceOf(Attribute::class);
            });

            test('Should return an attribute built from FIELD_NAME value and parent tag name', function () {
                $this->sut->value = 'ABC123';

                $source = $this->sut->toXML();

                expect($source)->toBeInstanceOf(Attribute::class);
                expect($source->name)->toBe('fakeAttr');
                expect($source->value)->toBe('ABC123');
            });

            test('Should return the very attribute instance given to parse', function () {
                $attribute = new Attribute('fakeAttr', 'ABC123');

                $this->sut->parse($attribute);

                expect($this->sut->toXML())->toBe($attribute);
            });
        });

        describe('__toString()', function () {
            test('Should return an empty string when the value was not initialized', function () {
                expect((string) $this->sut)->toBe('');
            });

            test('Should return serialized string on success', function () {
                $this->sut->value = 'ABC123';

                expect((string) $this->sut)->toBe('fakeAttr="ABC123"');
            });

            test('Should return the updated xml string after changing the value', function () {
                $this->sut->parse(new Attribute('fakeAttr', 'ORIGINAL'));

                $this->sut->value = 'CHANGED';

                expect((string) $this->sut)->toBe('fakeAttr="CHANGED"');
            });
        });
    });
});
