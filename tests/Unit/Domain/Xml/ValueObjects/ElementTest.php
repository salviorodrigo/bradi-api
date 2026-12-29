<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Xml\ValueObjects\Attribute;
use BradiApi\Domain\Xml\ValueObjects\Collection;
use BradiApi\Domain\Xml\ValueObjects\Element;
use BradiApi\Infra\Parses\XmlStringIterator;
use BradiApi\Tests\Doubles\Domain\Xml\FakeXmlIterator;
use BradiApi\Tests\TestCase;

describe('Element', function () {
    test('Should be declared', function () {
        $namespace = 'BradiApi\Domain\Xml\ValueObjects';
        $elementClass = $namespace . '\\Element';

        expect(class_exists($elementClass))->toBeTrue();
    });

    describe('properties', function () {
        describe('$name', function () {
            test('Should be declared', function () {
                $sut = new Element;
                expect($sut)->toHaveProperty('name');
            });

            test('Should have string type', function () {
                $reflection = new ReflectionClass(Element::class);
                $nameType = $reflection->getProperty('name')->getType();

                expect((string) $nameType)->toBe('string');
            });

            test('Should not allow null', function () {
                $reflection = new ReflectionClass(Element::class);
                $nameType = $reflection->getProperty('name')->getType();

                expect($nameType->allowsNull())->toBeFalse();
            });
        });

        describe('$value', function () {
            test('Should be declared', function () {
                $sut = new Element;
                expect($sut)->toHaveProperty('value');
            });

            test('Should have string type', function () {
                $reflection = new ReflectionClass(Element::class);
                $valueType = $reflection->getProperty('value')->getType();

                expect($valueType->getName())->toBe('string');
            });

            test('Should allow null', function () {
                $reflection = new ReflectionClass(Element::class);
                $valueType = $reflection->getProperty('value')->getType();

                expect($valueType->allowsNull())->toBeTrue();
            });

            test('Should default unset', function () {
                $sut = new Element;
                expect(isset($sut->value))->toBeFalse();
            });
        });

        describe('$attributes', function () {
            test('Should be declared', function () {
                $sut = new Element;
                expect($sut)->toHaveProperty('attributes');
            });

            test('Should be a Collection', function () {
                $reflection = new ReflectionClass(Element::class);
                $attributesType = $reflection->getProperty('attributes')->getType();

                expect($attributesType->getName())->toBe(Collection::class);
            });
        });

        describe('$children', function () {
            test('Should be declared', function () {
                $sut = new Element;
                expect($sut)->toHaveProperty('children');
            });

            test('Should be a Collection', function () {
                $reflection = new ReflectionClass(Element::class);
                $childrenType = $reflection->getProperty('children')->getType();

                expect($childrenType->getName())->toBe(Collection::class);
            });
        });
    });

    describe('methods', function () {
        describe('__construct()', function () {
            test('Should use XmlStringIterator by default', function () {
                $reflection = new ReflectionClass(Element::class);
                $iteratorParameter = $reflection->getConstructor()->getParameters()[0];

                expect($iteratorParameter->getDefaultValue())->toBeInstanceOf(XmlStringIterator::class);
            });

            test('Should keep the iterator as a private readonly dependency', function () {
                $reflection = new ReflectionClass(Element::class);
                $iteratorProperty = $reflection->getProperty('iterator');

                expect($iteratorProperty->isPrivate())->toBeTrue()
                    ->and($iteratorProperty->isReadOnly())->toBeTrue();
            });

            test('Should parse through the injected iterator instead of the default one', function () {
                $sut = new Element(new FakeXmlIterator);

                $parseResult = $sut->parse('<root id="10"><item>1</item></root>');

                expect($parseResult->isSuccess())->toBeTrue()
                    ->and($sut->name)->toBe('')
                    ->and($sut->value)->toBe('');
            });
        });

        describe('add()', function () {
            beforeEach(function () {
                /** @var TestCase $this */
                $this->sut = new Element;
                $this->sut->name = 'root';
            });

            test('Should store an Attribute in the attributes list', function () {
                $attribute = new Attribute('id', '42');

                $this->sut->add($attribute);

                expect($this->sut->attributes->count())->toBe(1);
                expect($this->sut->{$attribute->name})->toBe($attribute);
            });

            test('Should store an Element in the children list', function () {
                $child = new Element;
                $child->name = 'item';

                $this->sut->add($child);

                expect($this->sut->children->count())->toBe(1);
                expect($this->sut->{$child->name})->toBe($child);
            });

            test('Should store every Element from a Collection in the children list', function () {
                $first = new Element;
                $first->name = 'item';
                $first->value = '1';

                $second = new Element;
                $second->name = 'item';
                $second->value = '2';

                $third = new Element;
                $third->name = 'anotherItem';
                $third->value = 'aValue';

                $this->sut->add($first);
                $this->sut->add($second);
                $this->sut->add($third);

                expect($this->sut->item)->toEqual([$first, $second])
                    ->and($this->sut->anotherItem)->toBe($third)
                    ->and($this->sut->children->count())->toBe(2)
                    ->and($this->sut->children->countItem('item'))->toBe(2)
                    ->and($this->sut->children->countItem('anotherItem'))->toBe(1);
            });

            test('Should throw when an attribute name already exists', function () {
                $attribute = new Attribute('id', '42');
                $this->sut->add($attribute);

                expect(fn () => $this->sut->add($attribute))
                    ->toThrow(InvalidArgumentException::class, 'Attribute already exists.');
            });

            test('Should throw when the same Element instance is added twice', function () {
                $child = new Element;
                $child->name = 'item';

                $this->sut->add($child);

                expect(fn () => $this->sut->add($child))
                    ->toThrow(InvalidArgumentException::class, 'Child already exists.');
            });
        });

        describe('remove()', function () {
            beforeEach(function () {
                /** @var TestCase $this */
                $this->sut = new Element;
                $this->sut->name = 'root';
            });

            test('Should remove an Attribute', function () {
                $attribute = new Attribute('id', '42');
                $this->sut->add($attribute);

                $this->sut->remove($attribute);

                expect($this->sut->exists('id'))->toBeFalse();
            });

            test('Should remove an Element', function () {
                $child = new Element;
                $child->name = 'item';
                $this->sut->add($child);

                $this->sut->remove($child);

                expect(isset($this->sut->{$child->name}))->toBeFalse();
                expect($this->sut->exists('item'))->toBeFalse();
            });

            test('Should keep the remaining children as a packed list', function () {
                $names = ['first', 'second', 'third'];
                foreach ($names as $name) {
                    $child = new Element;
                    $child->name = $name;
                    $this->sut->add($child);
                }

                $this->sut->remove($this->sut->second);

                expect($this->sut->exists('second'))->toBeFalse();
                expect($this->sut->exists('first'))->toBeTrue();
                expect($this->sut->exists('third'))->toBeTrue();
                expect($this->sut->children->count())->toBe(2);
            });

            test('Should throw when the Attribute is absent', function () {
                $attribute = new Attribute('id', '42');
                $this->sut->add($attribute);

                expect(fn () => $this->sut->remove(new Attribute('status', 'ok')))
                    ->toThrow(InvalidArgumentException::class, 'Target is not attached to this element.');

                expect($this->sut->exists('id'))->toBeTrue();
            });

            test('Should throw when the Element is absent', function () {
                $child = new Element;
                $child->name = 'item';
                $this->sut->add($child);

                $absent = new Element;
                $absent->name = 'absent';

                expect(fn () => $this->sut->remove($absent))
                    ->toThrow(InvalidArgumentException::class, 'Target is not attached to this element.');

                expect($this->sut->exists('item'))->toBeTrue();
            });
        });

        describe('update()', function () {
            beforeEach(function () {
                /** @var TestCase $this */
                $this->sut = new Element;
                $this->sut->name = 'root';
            });

            test('Should swap an Element for another', function () {
                $oldChild = new Element;
                $oldChild->name = 'oldItem';
                $this->sut->add($oldChild);

                $newChild = new Element;
                $newChild->name = 'newItem';
                $newChild->value = 'value';

                $this->sut->update($oldChild, $newChild);

                expect($this->sut->children->count())->toBe(1);
                expect($this->sut->exists('oldItem'))->toBeFalse();
                expect($this->sut->exists('newItem'))->toBeTrue();
                expect($this->sut->newItem->value)->toBe('value');
            });

            test('Should swap an Attribute for another', function () {
                $oldAttribute = new Attribute('id', '42');
                $this->sut->add($oldAttribute);

                $this->sut->update($oldAttribute, new Attribute('id', '43'));

                expect($this->sut->attributes->count())->toBe(1);
                expect($this->sut->exists('id'))->toBeTrue();
                expect($this->sut->id->value)->toBe('43');
            });

            test('Should throw when replacing an Element with an Attribute', function () {
                $child = new Element;
                $child->name = 'item';
                $this->sut->add($child);

                expect(fn () => $this->sut->update($child, new Attribute('id', '42')))
                    ->toThrow(InvalidArgumentException::class, 'Cannot replace an Element with an Attribute or vice versa.');
            });

            test('Should throw when replacing an Attribute with an Element', function () {
                $attribute = new Attribute('id', '42');
                $this->sut->add($attribute);

                $child = new Element;
                $child->name = 'item';

                expect(fn () => $this->sut->update($attribute, $child))
                    ->toThrow(InvalidArgumentException::class, 'Cannot replace an Element with an Attribute or vice versa.');
            });

            test('Should throw when old child is not attached to the element', function () {
                $oldChild = new Element;
                $oldChild->name = 'oldItem';

                $newChild = new Element;
                $newChild->name = 'newItem';

                expect(fn () => $this->sut->update($oldChild, $newChild))
                    ->toThrow(InvalidArgumentException::class, 'Old child does not exist.');
            });
        });

        describe('registerIn()', function () {
            test('Should initialize children collection when it is missing', function () {
                $parent = new Element;
                $parent->name = 'root';
                unset($parent->children);

                $sut = new Element;
                $sut->name = 'item';
                $sut->registerIn($parent);

                expect(isset($parent->children))->toBeTrue()
                    ->and($parent->children->count())->toBe(1)
                    ->and($parent->item)->toBe($sut);
            });
        });

        describe('detachFrom()', function () {
            test('Should throw when children collection does not exist', function () {
                $parent = new Element;
                $parent->name = 'root';
                unset($parent->children);

                $sut = new Element;
                $sut->name = 'item';

                expect(fn () => $sut->detachFrom($parent))
                    ->toThrow(InvalidArgumentException::class, 'Child collection does not exist.');
            });

            test('Should throw when child name is not set in the children collection', function () {
                $parent = new Element;
                $parent->name = 'root';

                $sut = new Element;
                $sut->name = 'item';

                expect(fn () => $sut->detachFrom($parent))
                    ->toThrow(InvalidArgumentException::class, 'Child is not set in the children collection.');
            });

            test('Should throw when child instance is not present in the children collection', function () {
                $parent = new Element;
                $parent->name = 'root';

                $existingChild = new Element;
                $existingChild->name = 'item';
                $parent->add($existingChild);

                $sut = new Element;
                $sut->name = 'item';

                expect(fn () => $sut->detachFrom($parent))
                    ->toThrow(InvalidArgumentException::class, 'Child is not present in the children collection.');
            });
        });

        describe('exists()', function () {
            beforeEach(function () {
                /** @var TestCase $this */
                $this->sut = new Element;
                $this->sut->name = 'root';
                $this->sut->add(new Attribute('id', '42'));

                $child = new Element;
                $child->name = 'item';
                $this->sut->add($child);
            });

            test('Should return true when an attribute matches the name', function () {
                expect($this->sut->exists('id'))->toBeTrue();
            });

            test('Should return true when a child element matches the name', function () {
                expect($this->sut->exists('item'))->toBeTrue();
            });

            test('Should return false when nothing matches the name', function () {
                expect($this->sut->exists('unknown'))->toBeFalse();
            });
        });

        describe('parse()', function () {
            beforeEach(function () {
                /** @var TestCase $this */
                $this->sut = new Element;
            });

            test('Should return a failure Result when the candidate is not a valid XML string', function () {
                $parseResult = $this->sut->parse(['not-an-xml']);

                expect($parseResult)->toBeInstanceOf(Result::class)
                    ->and($parseResult->isFailure())->toBeTrue();
            });

            test('Should return a successful Result holding the same instance', function () {
                $parseResult = $this->sut->parse('<root><item>1</item></root>');

                expect($parseResult)->toBeInstanceOf(Result::class)
                    ->and($parseResult->isSuccess())->toBeTrue()
                    ->and($parseResult->getData())->toBe($this->sut);
            });

            test('Should parse name value attributes and children recursively', function () {
                $candidate = '<root id="10" status="ok"><item>1</item><item>2</item><meta><flag>true</flag></meta></root>';

                $parseResult = $this->sut->parse($candidate);

                expect($parseResult->isSuccess())->toBeTrue()
                    ->and($this->sut->name)->toBe('root')
                    ->and($this->sut->value)->toBe('')
                    ->and($this->sut->exists('id'))->toBeTrue()
                    ->and($this->sut->id->value)->toBe('10')
                    ->and($this->sut->status->value)->toBe('ok')
                    ->and($this->sut->children->count())->toBe(2)
                    ->and($this->sut->exists('item'))->toBeTrue()
                    ->and($this->sut->exists('meta'))->toBeTrue();

                $items = $this->sut->item;
                expect($items)->toBeArray();
                expect($items)->toHaveCount(2);
                expect($items[0]->value)->toBe('1');
                expect($items[1]->value)->toBe('2');

                $meta = $this->sut->meta;
                expect($meta->flag->value)->toBe('true');
            });

            test('Should parse a self-closing tag keeping its attributes', function () {
                $parseResult = $this->sut->parse('<item id="1"/>');

                expect($parseResult->isSuccess())->toBeTrue()
                    ->and($this->sut->name)->toBe('item')
                    ->and($this->sut->value)->toBe('')
                    ->and($this->sut->exists('id'))->toBeTrue()
                    ->and($this->sut->id->value)->toBe('1');
            });

            test('Should parse a self-closing tag written with a trailing space', function () {
                $parseResult = $this->sut->parse('<item id="1" />');

                expect($parseResult->isSuccess())->toBeTrue()
                    ->and($this->sut->name)->toBe('item')
                    ->and($this->sut->exists('id'))->toBeTrue()
                    ->and($this->sut->id->value)->toBe('1');
            });

            test('Should parse nested tags sharing the same name', function () {
                $parseResult = $this->sut->parse('<root><item><item>inner</item></item></root>');

                expect($parseResult->isSuccess())->toBeTrue()
                    ->and($this->sut->children->count())->toBe(1)
                    ->and($this->sut->exists('item'))->toBeTrue()
                    ->and($this->sut->item->exists('item'))->toBeTrue()
                    ->and($this->sut->item->item->value)->toBe('inner');
            });
        });

        describe('__get()', function () {
            beforeEach(function () {
                /** @var TestCase $this */
                $this->sut = new Element;
                $this->sut->name = 'root';

                $this->sut->add(new Attribute('id', '42'));

                $singleChild = new Element;
                $singleChild->name = 'single';
                $singleChild->value = 'single-value';

                $multiChildA = new Element;
                $multiChildA->name = 'multi';
                $multiChildA->value = 'a';

                $multiChildB = new Element;
                $multiChildB->name = 'multi';
                $multiChildB->value = 'b';

                $this->sut->add($singleChild);
                $this->sut->add($multiChildA);
                $this->sut->add($multiChildB);
            });

            test('Should return the attribute when the name matches an existing attribute', function () {
                expect($this->sut->id->value)->toBe('42');
            });

            test('Should return a single child element when the name matches one child', function () {
                $single = $this->sut->single;

                expect($single)->toBeInstanceOf(Element::class);
                expect($single->value)->toBe('single-value');
            });

            test('Should return an element list when the name matches multiple children', function () {
                $multi = $this->sut->multi;

                expect($multi)->toBeArray();
                expect($multi)->toHaveCount(2);
                expect(array_values(array_map(
                    fn (Element $element) => $element->value,
                    $multi
                )))->toBe(['a', 'b']);
            });

            test('Should return null when the attribute or child does not exist', function () {
                expect($this->sut->unknown)->toBeNull();
            });

            test('Should throw when attribute and child names are ambiguous', function () {
                $sut = new Element;
                $sut->name = 'root';
                $sut->add(new Attribute('id', '42'));

                $child = new Element;
                $child->name = 'id';
                $sut->add($child);

                expect(fn () => $sut->id)
                    ->toThrow(InvalidArgumentException::class, 'Ambiguous reference: both attribute and child exist with the same name.');
            });
        });

        describe('__toString()', function () {
            beforeEach(function () {
                /** @var TestCase $this */
                $this->sut = new Element;
                $this->sut->name = 'tag';
            });

            describe('auto-close', function () {
                test('Should return an auto-close tag when there is no value and no children', function () {
                    expect((string) $this->sut)->toBe('<tag/>');
                });

                test('Should return an auto-close tag with attribute when there is no value and no children', function () {
                    $this->sut->add(new Attribute('id', '1'));

                    expect((string) $this->sut)->toBe('<tag id="1"/>');
                });

                test('Should return an auto-close tag with multiple attributes', function () {
                    $this->sut->add(new Attribute('id', '1'));
                    $this->sut->add(new Attribute('status', 'active'));

                    expect((string) $this->sut)->toBe('<tag id="1" status="active"/>');
                });
            });

            describe('tag with value', function () {
                test('Should return the tag with a simple value', function () {
                    $this->sut->value = 'content';

                    expect((string) $this->sut)->toBe('<tag>content</tag>');
                });

                test('Should return the tag with value and attribute', function () {
                    $this->sut->value = 'content';
                    $this->sut->add(new Attribute('id', '1'));

                    expect((string) $this->sut)->toBe('<tag id="1">content</tag>');
                });

                test('Should return the tag with value and multiple attributes', function () {
                    $this->sut->value = 'content';
                    $this->sut->add(new Attribute('id', '1'));
                    $this->sut->add(new Attribute('type', 'A'));

                    expect((string) $this->sut)->toBe('<tag id="1" type="A">content</tag>');
                });
            });

            describe('tag with children', function () {
                test('Should return the tag with a single child', function () {
                    $this->sut->name = 'root';

                    $child = new Element;
                    $child->name = 'item';
                    $child->value = 'value';

                    $this->sut->add($child);

                    expect((string) $this->sut)->toBe('<root><item>value</item></root>');
                });

                test('Should return the tag with multiple children in insertion order', function () {
                    $this->sut->name = 'root';

                    $child1 = new Element;
                    $child1->name = 'a';
                    $child1->value = '1';

                    $child2 = new Element;
                    $child2->name = 'b';
                    $child2->value = '2';

                    $this->sut->add($child1);
                    $this->sut->add($child2);

                    expect((string) $this->sut)->toBe('<root><a>1</a><b>2</b></root>');
                });

                test('Should return the tag with nested children across multiple levels', function () {
                    $this->sut->name = 'root';

                    $middle = new Element;
                    $middle->name = 'middle';

                    $leaf = new Element;
                    $leaf->name = 'leaf';
                    $leaf->value = 'data';

                    $middle->add($leaf);
                    $this->sut->add($middle);

                    expect((string) $this->sut)->toBe('<root><middle><leaf>data</leaf></middle></root>');
                });

                test('Should return an auto-close child when it has no value and no grandchildren', function () {
                    $this->sut->name = 'root';

                    $child = new Element;
                    $child->name = 'empty';

                    $this->sut->add($child);

                    expect((string) $this->sut)->toBe('<root><empty/></root>');
                });
            });

            describe('special characters', function () {
                test('Should not escape ampersand in value', function () {
                    $this->sut->value = 'A&B';

                    expect((string) $this->sut)->toBe('<tag>A&B</tag>');
                });

                test('Should not escape less-than in value', function () {
                    $this->sut->value = '5<3';

                    expect((string) $this->sut)->toBe('<tag>5<3</tag>');
                });

                test('Should not escape greater-than in value', function () {
                    $this->sut->value = '5>3';

                    expect((string) $this->sut)->toBe('<tag>5>3</tag>');
                });

                test('Should not escape double quotes in attribute value', function () {
                    $this->sut->add(new Attribute('ref', 'say "hi"'));

                    expect((string) $this->sut)->toBe('<tag ref="say "hi""/>');
                });

                test('Should keep an already escaped value unchanged', function () {
                    $this->sut->value = 'A&amp;B';

                    expect((string) $this->sut)->toBe('<tag>A&amp;B</tag>');
                });

                test('Should return the source xml untouched after a parse round-trip', function () {
                    $candidate = '<root ref="A&amp;B"><tag>5&lt;3</tag></root>';

                    $sut = new Element;
                    $sut->parse($candidate);

                    expect((string) $sut)->toBe($candidate);
                });
            });

            describe('null and empty value', function () {
                test('Should treat null value as auto-close when there are no children', function () {
                    $this->sut->value = null;

                    expect((string) $this->sut)->toBe('<tag/>');
                });

                test('Should treat empty string value as auto-close when there are no children', function () {
                    $this->sut->value = '';

                    expect((string) $this->sut)->toBe('<tag/>');
                });
            });
        });
    });
});
