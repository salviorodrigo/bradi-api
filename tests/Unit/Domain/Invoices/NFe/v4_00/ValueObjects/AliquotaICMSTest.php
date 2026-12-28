<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\AliquotaICMS;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;

describe('AliquotaICMS', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects';
        $sut = $nameSpace . '\\AliquotaICMS';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if extends DFeElement', function () {
        $sut = new AliquotaICMS('parentTag');
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(AliquotaICMS::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('pICMS');
            });
        });
    });

    $buildElement = function (string $xmlString): Element {
        $element = new Element;
        $element->parse($xmlString);

        return $element;
    };

    $invokeValidation = function (string $methodName, Element $element) {
        $valueObject = new AliquotaICMS('parentTag');
        $validationMethod = new ReflectionMethod($valueObject, $methodName);

        return $validationMethod->invoke($valueObject, $element);
    };

    describe('methods', function () use ($buildElement, $invokeValidation) {
        describe('validateTagAttributes', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an attribute is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = AliquotaICMS::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagAttributes', $buildElement("<{$fieldName} attribute=\"aValue\"></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagElements', function () use ($buildElement, $invokeValidation) {
            test('Should fail if an element is provided', function () use ($buildElement, $invokeValidation) {
                $fieldName = AliquotaICMS::FIELD_NAME;
                $validationResult = $invokeValidation('validateTagElements', $buildElement("<{$fieldName}><unallowed/></{$fieldName}>"));
                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should succeed in border cases', function (string $candidate) {
                $element = new Element;
                $element->name = 'pICMS';
                $element->value = $candidate;
                $aliquotaICMS = new AliquotaICMS('parentTag');
                $sut = new ReflectionMethod($aliquotaICMS, 'validateTagValue');
                $sutResponse = $sut->invoke($aliquotaICMS, $element);
                expect($sutResponse)->toBeInstanceOf(Result::class);
                if ($sutResponse->isFailure()) {
                    $this->fail(json_encode($sutResponse->getError()));
                }

                expect($sutResponse->isSuccess())->toBeTrue();
            })->with([
                'standard' => '7.60',
                'with_decimals' => '12.3456',
                'min' => '0.00',
                'max' => '100.00',
            ]);

            test('Should fail if less than 0 is provided', function () {
                $candidate = '-0.01';
                $element = new Element;
                $element->name = 'pICMS';
                $element->value = $candidate;
                $aliquotaICMS = new AliquotaICMS('parentTag');
                $sut = new ReflectionMethod($aliquotaICMS, 'validateTagValue');
                $sutResponse = $sut->invoke($aliquotaICMS, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if greater than 100 is provided', function () {
                $candidate = '100.01';
                $element = new Element;
                $element->name = 'pICMS';
                $element->value = $candidate;
                $aliquotaICMS = new AliquotaICMS('parentTag');
                $sut = new ReflectionMethod($aliquotaICMS, 'validateTagValue');
                $sutResponse = $sut->invoke($aliquotaICMS, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if less than 2 decimal places is provided', function () {
                $candidate = '12.3';
                $element = new Element;
                $element->name = 'pICMS';
                $element->value = $candidate;
                $aliquotaICMS = new AliquotaICMS('parentTag');
                $sut = new ReflectionMethod($aliquotaICMS, 'validateTagValue');
                $sutResponse = $sut->invoke($aliquotaICMS, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if more than 4 decimal places is provided', function () {
                $candidate = '12.34567';
                $element = new Element;
                $element->name = 'pICMS';
                $element->value = $candidate;
                $aliquotaICMS = new AliquotaICMS('parentTag');
                $sut = new ReflectionMethod($aliquotaICMS, 'validateTagValue');
                $sutResponse = $sut->invoke($aliquotaICMS, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if non-numeric value is provided', function () {
                $candidate = 'abc';
                $element = new Element;
                $element->name = 'pICMS';
                $element->value = $candidate;
                $aliquotaICMS = new AliquotaICMS('parentTag');
                $sut = new ReflectionMethod($aliquotaICMS, 'validateTagValue');
                $sutResponse = $sut->invoke($aliquotaICMS, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });

            test('Should fail if a numeric value with spaces is provided', function ($candidate) {
                $element = new Element;
                $element->name = 'pICMS';
                $element->value = $candidate;
                $aliquotaICMS = new AliquotaICMS('parentTag');
                $sut = new ReflectionMethod($aliquotaICMS, 'validateTagValue');
                $sutResponse = $sut->invoke($aliquotaICMS, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            })->with([
                'leading space' => ' 12.34',
                'trailing space' => '12.34 ',
                'leading and trailing space' => ' 12.34 ',
            ]);

            test('Should fail if a value with comma as decimal separator is provided', function () {
                $candidate = '12,34';
                $element = new Element;
                $element->name = 'pICMS';
                $element->value = $candidate;
                $aliquotaICMS = new AliquotaICMS('parentTag');
                $sut = new ReflectionMethod($aliquotaICMS, 'validateTagValue');
                $sutResponse = $sut->invoke($aliquotaICMS, $element);
                expect($sutResponse->isFailure())->toBeTrue();
            });
        });
    });
});
