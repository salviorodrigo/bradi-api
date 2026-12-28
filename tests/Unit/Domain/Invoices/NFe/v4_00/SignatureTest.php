<?php

declare(strict_types=1);

use BradiApi\Domain\Invoices\NFe\v4_00\Signature;
use BradiApi\Domain\Invoices\Templates\DFeElement;

describe('Signature', function () {
    test('Should succeed if Signature is declared', function () {
        $namespace = 'BradiApi\Domain\Invoices\NFe\v4_00';
        $sut = $namespace . '\\Signature';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should succeed if Signature extends DFeElement', function () {
        $sut = new Signature;
        expect(is_subclass_of($sut, DFeElement::class))->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(Signature::class);
                $reflectedProperty = $reflection->getConstant('FIELD_NAME');
                expect($reflectedProperty)->toBe('Signature');
            });
        });

        describe('CHILD_ELEMENTS_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(Signature::class);
                $reflectedProperty = $reflection->getConstant('CHILD_ELEMENTS_ON_SEQUENCE');
                expect($reflectedProperty)->toBe(['SignedInfo', 'SignatureValue', 'KeyInfo']);
            });
        });

        describe('CHILD_ATTRIBUTES_ON_SEQUENCE', function () {
            test('Should be set correctly', function () {
                $reflection = new ReflectionClass(Signature::class);
                $reflectedProperty = $reflection->getConstant('CHILD_ATTRIBUTES_ON_SEQUENCE');
                expect($reflectedProperty)->toBe(['xmlns']);
            });
        });
    });

    describe('methods', function () {
        describe('validateTagAttributes', function () {
            test('Should succeed if attributes are provided', function () {
                $validationResult = $this->invokeValidation(
                    Signature::class,
                    'validateTagAttributes',
                    '<Signature xmlns="http://www.w3.org/2000/09/xmldsig#"></Signature>'
                );

                expect($validationResult->isSuccess())->toBeTrue();
            });
        });

        describe('validateTagElements', function () {
            test('Should succeed if all required tags are provided', function () {
                $validationResult = $this->invokeValidation(
                    Signature::class,
                    'validateTagElements',
                    '<Signature><SignedInfo></SignedInfo><SignatureValue></SignatureValue><KeyInfo></KeyInfo></Signature>'
                );

                expect($validationResult->isSuccess())->toBeTrue();
            });

            test('Should fail if a required tag is missing', function (string $xmlString) {
                $validationResult = $this->invokeValidation(Signature::class, 'validateTagElements', $xmlString);
                expect($validationResult->isFailure())->toBeTrue();
            })->with([
                'missing SignedInfo' => '<Signature><SignatureValue></SignatureValue><KeyInfo></KeyInfo></Signature>',
                'missing SignatureValue' => '<Signature><SignedInfo></SignedInfo><KeyInfo></KeyInfo></Signature>',
                'missing KeyInfo' => '<Signature><SignedInfo></SignedInfo><SignatureValue></SignatureValue></Signature>',
            ]);

            test('Should fail if a not allowed tag is provided', function () {
                $validationResult = $this->invokeValidation(
                    Signature::class,
                    'validateTagElements',
                    '<Signature><SignedInfo></SignedInfo><SignatureValue></SignatureValue><KeyInfo></KeyInfo><unallowed/></Signature>'
                );

                expect($validationResult->isFailure())->toBeTrue();
            });
        });

        describe('validateTagValue', function () {
            test('Should succeed if a value is provided', function () {
                $validationResult = $this->invokeValidation(Signature::class, 'validateTagValue', '<Signature>value</Signature>');
                expect($validationResult->isSuccess())->toBeTrue();
            });
        });
    });
});
