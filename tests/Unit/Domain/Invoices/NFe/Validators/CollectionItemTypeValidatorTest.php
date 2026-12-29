<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\NFe\Validators\CollectionItemTypeValidator;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeElement;

describe('CollectionItemTypeValidator', function () {
    test('Should be declared in the expected namespace', function () {
        $namespace = 'BradiApi\Domain\Invoices\NFe\Validators';
        $validatorClass = $namespace . '\\CollectionItemTypeValidator';
        expect(class_exists($validatorClass))->toBeTrue();
    });

    describe('methods', function () {
        describe('check()', function () {
            test('Should succeed when candidate is an instance of the expected class', function () {
                $candidate = new FakeDFeElement;

                $sut = new CollectionItemTypeValidator(FakeDFeElement::class);
                $sutResponse = $sut->check($candidate);

                expect($sutResponse)->toBeInstanceOf(Result::class)
                    ->and($sutResponse->isSuccess())->toBeTrue();
            });

            test('Should fail when candidate is not an instance of the expected class', function () {
                $candidate = new stdClass;

                $sut = new CollectionItemTypeValidator(FakeDFeElement::class);
                $sutResponse = $sut->check($candidate);

                expect($sutResponse->isFailure())->toBeTrue()
                    ->and($sutResponse->getError()->getMessage())
                    ->toBe(sprintf('must be an instance of "%s".', FakeDFeElement::class));
            });
        });
    });
});
