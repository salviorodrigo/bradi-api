<?php

declare(strict_types=1);

use BradiApi\Domain\Xml\ValueObjects\Element;
use BradiApi\Domain\Xml\ValueObjects\ElementList;
use BradiApi\Tests\TestCase;

describe('ElementList', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\Domain\Xml\ValueObjects';
        $sut = $nameSpace . '\\ElementList';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should be declared as final', function () {
        $sut = new ReflectionClass(ElementList::class);
        expect($sut->isFinal())->toBeTrue();
    });

    describe('properties', function () {
        describe('$records', function () {
            test('Should be declared', function () {
                $sut = new ElementList;
                expect($sut)->toHaveProperty('records');
            });

            test('Should be an array', function () {
                $reflection = new ReflectionClass(ElementList::class);
                $sut = $reflection->getProperty('records')->getType();
                expect($sut->getName())->toBe('array');
            });

            test('Should start empty', function () {
                $sut = new ElementList;
                expect($sut->records)->toBe([]);
            });

            test('Should keep a packed list of elements', function () {
                $first = new Element;
                $first->name = 'item';
                $second = new Element;
                $second->name = 'anotherItem';

                $sut = new ElementList;
                $sut->add($first);
                $sut->add($second);

                expect(array_keys($sut->records))->toBe(['item', 'anotherItem']);
                expect($sut->records['item'][0])->toBeInstanceOf(Element::class);
                expect($sut->records['anotherItem'][0])->toBeInstanceOf(Element::class);
            });
        });
    });

    describe('methods', function () {
        beforeEach(function () {
            /** @var TestCase $this */
            $this->sut = new ElementList;
        });

        describe('add()', function () {
            test('Should store the element in records', function () {
                $child = new Element;
                $child->name = 'item';
                $child->value = 'a';

                $this->sut->add($child);

                expect($this->sut->records)->toHaveCount(1);
                expect($this->sut->records['item'])->toHaveCount(1);
                expect($this->sut->records['item'][0])->toBe($child);
            });

            test('Should append elements in insertion order', function () {
                foreach (['first', 'second', 'third'] as $name) {
                    $child = new Element;
                    $child->name = $name;
                    $this->sut->add($child);
                }

                expect(array_keys($this->sut->records))
                    ->toBe(['first', 'second', 'third']);
            });

            test('Should throw when trying to add the same element instance twice', function () {
                $child = new Element;
                $child->name = 'item';
                $child->value = 'a';

                $this->sut->add($child);

                expect(fn () => $this->sut->add($child))
                    ->toThrow(InvalidArgumentException::class, 'The same Element instance is already present in this list.');
            });

            test('Should not accept structurally identical elements from distinct instances', function () {
                $child = new Element;
                $child->name = 'item';
                $child->value = 'a';

                $sameValueChild = new Element;
                $sameValueChild->name = 'item';
                $sameValueChild->value = 'a';

                $this->sut->add($child);

                expect(fn () => $this->sut->add($sameValueChild))
                    ->toThrow(InvalidArgumentException::class, 'The same Element instance is already present in this list.');
            });
        });

        describe('indexOf()', function () {
            test('Should return the position of an element by identity', function () {
                $first = new Element;
                $first->name = 'item';
                $second = new Element;
                $second->name = 'anotherItem';
                $third = new Element;
                $third->name = 'anotherItem';
                $third->value = 'value';

                $this->sut->add($first);
                $this->sut->add($second);
                $this->sut->add($third);

                expect($this->sut->indexOf($first))->toBe(0);
                expect($this->sut->indexOf($second))->toBe(0);
                expect($this->sut->indexOf($third))->toBe(1);
            });

            test('Should return null when the element is absent', function () {
                $absent = new Element;
                $absent->name = 'item';

                expect($this->sut->indexOf($absent))->toBeNull();
            });

            test('Should match a structurally identical element from another instance', function () {
                $child = new Element;
                $child->name = 'item';
                $child->value = 'a';

                $twin = new Element;
                $twin->name = 'item';
                $twin->value = 'a';

                $this->sut->add($child);

                expect($this->sut->indexOf($twin))->toBe(0);
            });
        });

        describe('exists()', function () {
            test('Should return true when the element instance is present', function () {
                $child = new Element;
                $child->name = 'item';
                $child->value = 'a';

                $this->sut->add($child);
                expect($this->sut->exists($child))->toBeTrue();
            });

            test('Should return true for a structurally identical element from another instance', function () {
                $child = new Element;
                $child->name = 'item';
                $child->value = 'a';

                $twin = new Element;
                $twin->name = 'item';
                $twin->value = 'a';

                $this->sut->add($child);

                expect($this->sut->exists($twin))->toBeTrue();
            });

            test('Should return false when the list is empty', function () {
                $absent = new Element;
                $absent->name = 'item';

                expect((new ElementList)->exists($absent))->toBeFalse();
            });

            test('Should return false when element is absent in populated list', function () {
                $child = new Element;
                $child->name = 'item';

                $absent = new Element;
                $absent->name = 'anotherItem';

                $this->sut->add($child);

                expect($this->sut->exists($absent))->toBeFalse();
            });
        });

        describe('remove()', function () {
            test('Should remove the element', function () {
                $child = new Element;
                $child->name = 'item';

                $this->sut->add($child);
                $this->sut->remove($child);

                expect($this->sut->records)->toBe([]);
            });

            test('Should keep same order list when removing an single element', function () {
                $first = new Element;
                $first->name = 'first';
                $second = new Element;
                $second->name = 'second';
                $third = new Element;
                $third->name = 'third';

                $this->sut->add($first);
                $this->sut->add($second);
                $this->sut->add($third);
                $this->sut->remove($second);

                expect(array_keys($this->sut->records))->toBe(['first', 'third']);
                expect($this->sut->records['first'])->toBe([$first]);
                expect($this->sut->records['third'])->toBe([$third]);
            });

            test('Should keep same order list when removing one of multiple element', function () {
                $first = new Element;
                $first->name = 'first';
                $second = new Element;
                $second->name = 'second';
                $third = new Element;
                $third->name = 'mutiple';
                $third->value = 'value';
                $fourth = new Element;
                $fourth->name = 'mutiple';
                $fourth->value = 'anotherValue';

                $this->sut->add($first);
                $this->sut->add($second);
                $this->sut->add($third);
                $this->sut->add($fourth);
                $this->sut->remove($third);

                expect(array_keys($this->sut->records))->toBe(['first', 'second', 'mutiple']);
                expect($this->sut->records['mutiple'])->toBe([$fourth]);
            });

            test('Should do nothing when the element is absent', function () {
                $child = new Element;
                $child->name = 'item';

                $absent = new Element;
                $absent->name = 'anotherItem';

                $this->sut->add($child);
                $this->sut->remove($absent);

                expect($this->sut->records)->toHaveCount(1);
                expect($this->sut->records['item'])->toBe([$child]);
            });
        });

        describe('__get()', function () {
            beforeEach(function () {
                $single = new Element;
                $single->name = 'single';
                $single->value = 'one';

                $multiA = new Element;
                $multiA->name = 'multi';
                $multiA->value = 'a';

                $multiB = new Element;
                $multiB->name = 'multi';
                $multiB->value = 'b';

                $this->sut->add($single);
                $this->sut->add($multiA);
                $this->sut->add($multiB);
            });

            test('Should return a single element when only one record matches', function () {
                $result = $this->sut->single;

                expect($result)->toBeInstanceOf(Element::class);
                expect($result?->value)->toBe('one');
            });

            test('Should return an array with multiple elements when multiple records match', function () {
                $result = $this->sut->multi;

                expect($result)->toBeArray();
                expect($result)->toHaveCount(2);
                expect(array_values(array_map(
                    fn (Element $element) => $element->value,
                    $result
                )))->toBe(['a', 'b']);
            });

            test('Should return null when no element matches by name', function () {
                expect($this->sut->unknown)->toBeNull();
            });
        });

        describe('__toString()', function () {
            test('Should return an empty string when there are no records', function () {
                $sut = new ElementList([]);
                expect((string) $sut)->toBe('');
            });

            test('Should return the concatenated string of all elements', function () {
                $first = new Element;
                $first->name = 'first';

                $second = new Element;
                $second->name = 'second';
                $second->value = 'value';

                $third = new Element;
                $third->name = 'second';
                $third->value = 'anotherValue';

                $sut = new ElementList;
                $sut->add($first);
                $sut->add($second);
                $sut->add($third);
                expect((string) $sut)->toBe('<first/><second>value</second><second>anotherValue</second>');
            });
        });
    });
});
