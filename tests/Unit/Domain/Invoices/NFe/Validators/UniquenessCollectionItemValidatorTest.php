<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\NFe\Validators\UniquenessCollectionItemValidator;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeElement;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeElementCollection;

describe('UniquenessCollectionItemValidator', function () {
    test('Should be declared in the expected namespace', function () {
        $namespace = 'BradiApi\Domain\Invoices\NFe\Validators';
        $validatorClass = $namespace . '\\UniquenessCollectionItemValidator';
        expect(class_exists($validatorClass))->toBeTrue();
    });

    describe('methods', function () {
        describe('check()', function () {
            test('Should succeed when the candidate instance is not in the collection', function () {
                $collection = new FakeDFeElementCollection;
                $candidate = new FakeDFeElement;

                $sut = new UniquenessCollectionItemValidator($collection);
                $sutResponse = $sut->check($candidate);

                expect($sutResponse)->toBeInstanceOf(Result::class)
                    ->and($sutResponse->isSuccess())->toBeTrue();
            });

            test('Should fail when the same candidate instance is already in the collection', function () {
                $collection = new FakeDFeElementCollection;
                $candidate = new FakeDFeElement;
                $addResult = $collection->add($candidate);
                if ($addResult->isFailure()) {
                    $this->fail(json_encode($addResult->getError()));
                }

                $sut = new UniquenessCollectionItemValidator($collection);
                $sutResponse = $sut->check($candidate);

                expect($sutResponse->isFailure())->toBeTrue()
                    ->and($sutResponse->getError()->getMessage())
                    ->toBe('Item must be unique within the collection.');
            });

            test('Should succeed when a different instance has the same value', function () {
                $collection = new FakeDFeElementCollection;
                $registered = new FakeDFeElement;
                $registered->value = 'same';
                $addResult = $collection->add($registered);
                if ($addResult->isFailure()) {
                    $this->fail(json_encode($addResult->getError()));
                }

                $candidate = new FakeDFeElement;
                $candidate->value = 'same';

                $sut = new UniquenessCollectionItemValidator($collection);
                $sutResponse = $sut->check($candidate);

                expect($sutResponse->isSuccess())->toBeTrue();
            });
        });
    });
});
