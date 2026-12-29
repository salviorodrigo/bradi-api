<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Xml\Validators\MaxDFeCollectionSizeValidator;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('MaxDFeCollectionSizeValidator', function () {
    test('Should be declared in the expected namespace', function () {
        $namespace = 'BradiApi\Domain\Xml\Validators';
        $validatorClass = $namespace . '\\MaxDFeCollectionSizeValidator';
        expect(class_exists($validatorClass))->toBeTrue();
    });

    describe('methods', function () {
        describe('check()', function () {
            test('Should succeed if the collection size is up to the max', function (string $candidate) {
                $xmlElement = new Element;
                $parseResult = $xmlElement->parse($candidate);
                if ($parseResult->isFailure()) {
                    $this->fail($parseResult->getError()->getMessage());
                }

                $sut = new MaxDFeCollectionSizeValidator('det', 2);
                $sutResponse = $sut->check($xmlElement);
                expect($sutResponse)->toBeInstanceOf(Result::class);
                expect($sutResponse->isSuccess())->toBeTrue();
            })->with([
                'empty' => '<root></root>',
                'below_max' => '<root><det/></root>',
                'exact_max' => '<root><det/><det/></root>',
            ]);

            test('Should fail if the collection size exceeds the max', function () {
                $xmlElement = new Element;
                $parseResult = $xmlElement->parse('<root><det/><det/><det/></root>');
                if ($parseResult->isFailure()) {
                    $this->fail($parseResult->getError()->getMessage());
                }

                $sut = new MaxDFeCollectionSizeValidator('det', 2);
                $sutResponse = $sut->check($xmlElement);
                expect($sutResponse->isFailure())->toBeTrue();
                expect($sutResponse->getError()->getMessage())
                    ->toBe('Collection size exceeds maximum of 2. 3 items given.');
            });

            test('Should ignore non-target tags when counting collection items', function () {
                $xmlElement = new Element;
                $parseResult = $xmlElement->parse('<root><other/><det/><other/><det/></root>');
                if ($parseResult->isFailure()) {
                    $this->fail($parseResult->getError()->getMessage());
                }

                $sut = new MaxDFeCollectionSizeValidator('det', 2);
                $sutResponse = $sut->check($xmlElement);
                expect($sutResponse->isSuccess())->toBeTrue();
            });

            test('Should fail if candidate is not an Element instance', function () {
                $sut = new MaxDFeCollectionSizeValidator('det', 2);
                $sutResponse = $sut->check('aValue');
                expect($sutResponse->isFailure())->toBeTrue();
                expect($sutResponse->getError()->getMessage())
                    ->toBe('Candidate must be an Element::class.');
            });
        });
    });
});
