<?php

declare(strict_types=1);

use BradiApi\Domain\Xml\ValueObjects\Attribute;
use BradiApi\Domain\Xml\ValueObjects\Collection;
use BradiApi\Domain\Xml\ValueObjects\Element;
use BradiApi\Tests\TestCase;

describe('Collection', function () {
    test('Should be declared', function () {
        $namespace = 'BradiApi\Domain\Xml\ValueObjects';
        $collectionClass = $namespace . '\\Collection';

        expect(class_exists($collectionClass))->toBeTrue();
    });

    describe('properties', function () {
        describe('$name', function () {
            test('Should be declared', function () {
                $sut = new Collection('attributes', Attribute::class);
                expect($sut)->toHaveProperty('name');
            });

            test('Should have string type', function () {
                $reflection = new ReflectionClass(Collection::class);
                $nameType = $reflection->getProperty('name')->getType();

                expect($nameType->getName())->toBe('string');
            });

            test('Should be a promoted readonly property', function () {
                $reflection = new ReflectionClass(Collection::class);
                $nameProperty = $reflection->getProperty('name');

                expect($nameProperty->isPromoted())->toBeTrue()
                    ->and($nameProperty->isReadOnly())->toBeTrue();
            });
        });

        describe('$dataType', function () {
            test('Should be declared', function () {
                $sut = new Collection('attributes', Attribute::class);
                expect($sut)->toHaveProperty('dataType');
            });

            test('Should have string type', function () {
                $reflection = new ReflectionClass(Collection::class);
                $dataTypeType = $reflection->getProperty('dataType')->getType();

                expect($dataTypeType->getName())->toBe('string');
            });

            test('Should be a promoted readonly property', function () {
                $reflection = new ReflectionClass(Collection::class);
                $dataTypeProperty = $reflection->getProperty('dataType');

                expect($dataTypeProperty->isPromoted())->toBeTrue()
                    ->and($dataTypeProperty->isReadOnly())->toBeTrue();
            });
        });

        describe('$records', function () {
            test('Should be declared as private array', function () {
                $reflection = new ReflectionClass(Collection::class);
                $recordsProperty = $reflection->getProperty('records');
                $recordsType = $recordsProperty->getType();

                expect($recordsProperty->isPrivate())->toBeTrue()
                    ->and($recordsType->getName())->toBe('array');
            });
        });
    });

    describe('methods', function () {
        describe('__construct()', function () {
            test('Should throw when data type is not Element or Attribute', function () {
                expect(fn () => new Collection('items', 'stdClass'))
                    ->toThrow(
                        InvalidArgumentException::class,
                        'Data type must be either Element::class or Attribute::class. stdClass given.'
                    );
            });

            test('Should add initial items when all of them match the data type', function () {
                $first = new Attribute('id', '10');
                $second = new Attribute('id', '11');
                $third = new Attribute('status', 'ok');

                $sut = new Collection('attributes', Attribute::class, [$first, $second, $third]);

                expect($sut->count())->toBe(2)
                    ->and($sut->countItem('id'))->toBe(2)
                    ->and($sut->countItem('status'))->toBe(1)
                    ->and($sut->exists($first))->toBeTrue()
                    ->and($sut->exists($second))->toBeTrue()
                    ->and($sut->exists($third))->toBeTrue();
            });

            test('Should throw when any initial item has an invalid type', function () {
                $item = new Element;
                $item->name = 'item';

                expect(fn () => new Collection('attributes', Attribute::class, [$item]))
                    ->toThrow(
                        InvalidArgumentException::class,
                        'All initial items must be of type ' . Attribute::class
                    );
            });
        });

        describe('add()', function () {
            beforeEach(function () {
                /** @var TestCase $this */
                $this->sut = new Collection('attributes', Attribute::class);
            });

            test('Should add an item grouped by its name', function () {
                $id = new Attribute('id', '10');
                $status = new Attribute('status', 'ok');

                $this->sut->add($id);
                $this->sut->add($status);

                expect($this->sut->count())->toBe(2)
                    ->and($this->sut->countItem('id'))->toBe(1)
                    ->and($this->sut->countItem('status'))->toBe(1)
                    ->and($this->sut->exists($id))->toBeTrue()
                    ->and($this->sut->exists($status))->toBeTrue();
            });

            test('Should allow different instances sharing the same name', function () {
                $first = new Attribute('id', '10');
                $second = new Attribute('id', '11');

                $this->sut->add($first);
                $this->sut->add($second);

                expect($this->sut->count())->toBe(1)
                    ->and($this->sut->countItem('id'))->toBe(2);
            });

            test('Should throw when item type differs from collection data type', function () {
                $item = new Element;
                $item->name = 'item';

                expect(fn () => $this->sut->add($item))
                    ->toThrow(
                        InvalidArgumentException::class,
                        'Item must be of type ' . Attribute::class
                    );
            });

            test('Should throw when the same item instance is added twice', function () {
                $item = new Attribute('id', '10');
                $this->sut->add($item);

                expect(fn () => $this->sut->add($item))
                    ->toThrow(InvalidArgumentException::class, 'Item already exists in the collection.');
            });
        });

        describe('replace()', function () {
            beforeEach(function () {
                /** @var TestCase $this */
                $this->sut = new Collection('attributes', Attribute::class);
            });

            test('Should replace an existing item with another of the same type', function () {
                $new = new Attribute('id', '11');
                $old = new Attribute('id', '10');
                $this->sut->add($old);

                $this->sut->replace($old, $new);

                expect($this->sut->exists($old))->toBeFalse()
                    ->and($this->sut->exists($new))->toBeTrue()
                    ->and($this->sut->countItem('id'))->toBe(1)
                    ->and($this->sut->get('id')[0]->value)->toBe('11');
            });

            test('Should throw when old item does not exist in the collection', function () {
                $missing = new Attribute('id', '99');
                $new = new Attribute('id', '11');

                expect(fn () => $this->sut->replace($missing, $new))
                    ->toThrow(InvalidArgumentException::class, 'Item does not exist in the collection.');
            });

            test('Should throw when new item type differs from collection data type', function () {
                $new = new Element;
                $new->name = 'item';
                $old = new Attribute('id', '10');
                $this->sut->add($old);

                expect(fn () => $this->sut->replace($old, $new))
                    ->toThrow(
                        InvalidArgumentException::class,
                        'Item must be of type ' . Attribute::class
                    );
            });
        });

        describe('remove()', function () {
            beforeEach(function () {
                /** @var TestCase $this */
                $this->sut = new Collection('attributes', Attribute::class);
            });

            test('Should remove an existing item', function () {
                $item = new Attribute('id', '10');
                $this->sut->add($item);

                $this->sut->remove($item);

                expect($this->sut->isEmpty())->toBeTrue()
                    ->and($this->sut->count())->toBe(0);
            });

            test('Should keep remaining items when removing one item from the same key', function () {
                $first = new Attribute('id', '10');
                $second = new Attribute('id', '11');
                $this->sut->add($first);
                $this->sut->add($second);

                $this->sut->remove($first);

                expect($this->sut->count())->toBe(1)
                    ->and($this->sut->countItem('id'))->toBe(1)
                    ->and($this->sut->exists($second))->toBeTrue();
            });

            test('Should throw when target key is not set', function () {
                expect(fn () => $this->sut->remove(new Attribute('id', '10')))
                    ->toThrow(InvalidArgumentException::class, 'Item is not set in the collection.');
            });

            test('Should throw when key exists but item instance is missing', function () {
                $existing = new Attribute('id', '10');
                $missing = new Attribute('id', '10');
                $this->sut->add($existing);

                expect(fn () => $this->sut->remove($missing))
                    ->toThrow(InvalidArgumentException::class, 'Item does not exist in the collection.');
            });
        });

        describe('exists()', function () {
            test('Should return true only for the stored instance', function () {
                $sut = new Collection('attributes', Attribute::class);
                $stored = new Attribute('id', '10');
                $sameDataDifferentInstance = new Attribute('id', '10');
                $sut->add($stored);

                expect($sut->exists($stored))->toBeTrue()
                    ->and($sut->exists($sameDataDifferentInstance))->toBeFalse();
            });
        });

        describe('isSet()', function () {
            test('Should return true when at least one item exists for the key', function () {
                $sut = new Collection('attributes', Attribute::class);
                $sut->add(new Attribute('id', '10'));

                expect($sut->isSet('id'))->toBeTrue();
            });

            test('Should return false when key does not exist', function () {
                $sut = new Collection('attributes', Attribute::class);

                expect($sut->isSet('missing'))->toBeFalse();
            });
        });

        describe('count()', function () {
            test('Should count distinct keys and not total items', function () {
                $sut = new Collection('attributes', Attribute::class);
                $sut->add(new Attribute('id', '10'));
                $sut->add(new Attribute('id', '11'));
                $sut->add(new Attribute('status', 'ok'));

                expect($sut->count())->toBe(2);
            });
        });

        describe('countItem()', function () {
            test('Should count items for a specific key', function () {
                $sut = new Collection('attributes', Attribute::class);
                $sut->add(new Attribute('id', '10'));
                $sut->add(new Attribute('id', '11'));

                expect($sut->countItem('id'))->toBe(2);
            });

            test('Should throw when key does not exist', function () {
                $sut = new Collection('attributes', Attribute::class);

                expect(fn () => $sut->countItem('id'))
                    ->toThrow(InvalidArgumentException::class, 'Item is not set in the collection.');
            });
        });

        describe('isEmpty()', function () {
            test('Should return true when collection has no items', function () {
                $sut = new Collection('attributes', Attribute::class);

                expect($sut->isEmpty())->toBeTrue();
            });

            test('Should return false when collection has at least one key', function () {
                $sut = new Collection('attributes', Attribute::class);
                $sut->add(new Attribute('id', '10'));

                expect($sut->isEmpty())->toBeFalse();
            });
        });

        describe('uSort()', function () {
            test('Should apply sorting callback to top-level records', function () {
                $sut = new Collection('attributes', Attribute::class);
                $sut->add(new Attribute('b', '2'));
                $sut->add(new Attribute('a', '1'));

                $sut->uSort(
                    fn (array $leftItems, array $rightItems): int => strcmp($leftItems[0]->name, $rightItems[0]->name)
                );

                $all = $sut->getAll();
                expect($all[0]->name)->toBe('a')
                    ->and($all[1]->name)->toBe('b');
            });
        });

        describe('uSortItem()', function () {
            test('Should sort items for the given key', function () {
                $sut = new Collection('attributes', Attribute::class);
                $sut->add(new Attribute('id', '30'));
                $sut->add(new Attribute('id', '10'));
                $sut->add(new Attribute('id', '20'));

                $sut->uSortItem('id', fn (Attribute $a, Attribute $b): int => strcmp((string) $a->value, (string) $b->value));

                $idItems = $sut->get('id');
                expect($idItems[0]->value)->toBe('10')
                    ->and($idItems[1]->value)->toBe('20')
                    ->and($idItems[2]->value)->toBe('30');
            });

            test('Should throw when key does not exist', function () {
                $sut = new Collection('attributes', Attribute::class);

                expect(fn () => $sut->uSortItem('id', fn (Attribute $a, Attribute $b): int => 0))
                    ->toThrow(InvalidArgumentException::class, 'Item is not set in the collection.');
            });
        });

        describe('get()', function () {
            test('Should return all items for the target key', function () {
                $sut = new Collection('attributes', Attribute::class);
                $first = new Attribute('id', '10');
                $second = new Attribute('id', '11');
                $sut->add($first);
                $sut->add($second);

                expect($sut->get('id'))->toBe([$first, $second]);
            });

            test('Should throw when key does not exist', function () {
                $sut = new Collection('attributes', Attribute::class);

                expect(fn () => $sut->get('id'))
                    ->toThrow(InvalidArgumentException::class, 'Item is not set in the collection.');
            });
        });

        describe('getAll()', function () {
            test('Should return a flat list with all stored items', function () {
                $sut = new Collection('attributes', Attribute::class);
                $first = new Attribute('id', '10');
                $second = new Attribute('status', 'ok');
                $third = new Attribute('id', '11');
                $sut->add($first);
                $sut->add($second);
                $sut->add($third);

                expect($sut->getAll())->toBe([$first, $third, $second]);
            });
        });

        describe('getKeys()', function () {
            test('Should return collection keys', function () {
                $sut = new Collection('attributes', Attribute::class);
                $sut->add(new Attribute('id', '10'));
                $sut->add(new Attribute('status', 'ok'));

                expect($sut->getKeys())->toBe(['id', 'status']);
            });
        });

        describe('getItemIndex()', function () {
            test('Should throw when private lookup target does not exist', function () {
                $sut = new Collection('attributes', Attribute::class);
                $reflection = new ReflectionClass(Collection::class);
                $method = $reflection->getMethod('getItemIndex');

                expect(fn () => $method->invoke($sut, new Attribute('id', '10')))
                    ->toThrow(InvalidArgumentException::class, 'Item does not exist in the collection.');
            });
        });
    });
});
