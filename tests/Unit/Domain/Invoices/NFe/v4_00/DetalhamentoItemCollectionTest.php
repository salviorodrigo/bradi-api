<?php

declare(strict_types=1);

use BradiApi\Domain\Invoices\NFe\v4_00\DetalhamentoItem;
use BradiApi\Domain\Invoices\NFe\v4_00\DetalhamentoItemCollection;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\NumeroItem;
use BradiApi\Domain\Invoices\Templates\DFeElementCollection;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('DetalhamentoItemCollection', function () {
    test('Should be declared in the expected namespace', function () {
        $namespace = 'BradiApi\Domain\Invoices\NFe\v4_00';
        $className = $namespace . '\\DetalhamentoItemCollection';
        expect(class_exists($className))->toBeTrue();
    });

    test('Should succeed if DetalhamentoItemCollection extends DFeElementCollection', function () {
        $sut = new DetalhamentoItemCollection;
        expect(is_subclass_of($sut, DFeElementCollection::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('BASE_CLASS', function () {
            test('Should be a DetalhamentoItem::class', function () {
                $reflection = new ReflectionClass(DetalhamentoItemCollection::class);
                $reflectedProperty = $reflection->getConstant('BASE_CLASS');
                expect($reflectedProperty)->toBe(DetalhamentoItem::class);
            });
        });
    });

    describe('methods', function () {
        describe('sync', function () {
            test('Should sort collection items by nItem before synchronizing', function () {
                $collection = new DetalhamentoItemCollection('root');
                $secondItem = new DetalhamentoItem('root');
                $secondItemNumber = new NumeroItem('det');
                $secondItemNumber->value = '2';
                $secondItem->nItem = $secondItemNumber;

                $firstItem = new DetalhamentoItem('root');
                $firstItemNumber = new NumeroItem('det');
                $firstItemNumber->value = '1';
                $firstItem->nItem = $firstItemNumber;

                $collection->add($secondItem);
                $collection->add($firstItem);

                expect($collection->collection[0]->nItem->value)->toBe('1')
                    ->and($collection->collection[1]->nItem->value)->toBe('2');
            });
        });

        describe('remove', function () {
            test('Should remove item and renumber remaining nItem sequence', function () {
                $collection = new DetalhamentoItemCollection('root');
                $firstItem = new DetalhamentoItem('root');
                $firstItemNumber = new NumeroItem('det');
                $firstItemNumber->value = '1';
                $firstItem->nItem = $firstItemNumber;

                $secondItem = new DetalhamentoItem('root');
                $secondItemNumber = new NumeroItem('det');
                $secondItemNumber->value = '2';
                $secondItem->nItem = $secondItemNumber;

                $thirdItem = new DetalhamentoItem('root');
                $thirdItemNumber = new NumeroItem('det');
                $thirdItemNumber->value = '3';
                $thirdItem->nItem = $thirdItemNumber;

                $collection->add($firstItem);
                $collection->add($secondItem);
                $collection->add($thirdItem);

                $collection->remove($secondItem);

                expect($collection->collection)->toHaveCount(2)
                    ->and($collection->collection[0]->nItem->value)->toBe('1')
                    ->and($collection->collection[1]->nItem->value)->toBe('2');
            });
        });

        describe('validateCollection', function () {
            test('Should succeed if a valid collection of DetalhamentoItem elements is provided', function () {
                $xmlString = '<root><det nItem="1"></det><det nItem="2"></det><det nItem="3"></det></root>';
                $xmlElement = new Element;
                $parseResult = $xmlElement->parse($xmlString);
                if ($parseResult->isFailure()) {
                    $this->fail(json_encode($parseResult->getError()));
                }

                $detalhamentoItem = new DetalhamentoItemCollection($xmlElement->name);
                $validateCollectionMethod = new ReflectionMethod($detalhamentoItem, 'validateCollection');
                $sutResponse = $validateCollectionMethod->invoke($detalhamentoItem, $xmlElement);
                expect($sutResponse->isSuccess())->toBeTrue();
            });

            test('Should fail if a collection with more than 990 elements is provided', function () {
                $xmlString = '<root>';
                for ($i = 1; $i <= 991; $i++) {
                    $xmlString .= '<det nItem="' . $i . '"></det>';
                }
                $xmlString .= '</root>';
                $xmlElement = new Element;
                $parseResult = $xmlElement->parse($xmlString);
                if ($parseResult->isFailure()) {
                    $this->fail(json_encode($parseResult->getError()));
                }

                $detalhamentoItem = new DetalhamentoItemCollection($xmlElement->name);
                $validateCollectionMethod = new ReflectionMethod($detalhamentoItem, 'validateCollection');
                $sutResponse = $validateCollectionMethod->invoke($detalhamentoItem, $xmlElement);
                expect($sutResponse->isFailure())->toBeTrue()
                    ->and($sutResponse->getError()->details[0]->messages)
                    ->toContain('Collection size exceeds maximum of 990. 991 items given.');
            });
        });
    });
});
