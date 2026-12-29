<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\Validators\ExactlyOneTagValidator;

describe('ExactlyOneTagValidator', function () {
    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\Validators';
        $sut = $nameSpace . '\\ExactlyOneTagValidator';
        expect(class_exists($sut))->toBeTrue();
    });

    describe('methods', function () {
        describe('check()', function () {
            test('Should succeed if exactly one of the tags is informed', function (string $xmlString) {
                $sut = new ExactlyOneTagValidator(['CNPJ', 'CPF']);
                $sutResponse = $sut->check($this->makeElement($xmlString));
                expect($sutResponse)->toBeInstanceOf(Result::class);
                expect($sutResponse->isSuccess())->toBeTrue();
            })->with([
                'first_option' => '<dest><CNPJ>04840356000194</CNPJ></dest>',
                'second_option' => '<dest><CPF>67422533048</CPF></dest>',
            ]);

            test('Should fail if none or multiple of the tags are informed', function (string $xmlString) {
                $sut = new ExactlyOneTagValidator(['CNPJ', 'CPF']);
                $sutResponse = $sut->check($this->makeElement($xmlString));
                expect($sutResponse->isFailure())->toBeTrue();
                expect($sutResponse->getError()->getMessage())
                    ->toBe('Exactly one of the following tags must be informed: CNPJ, CPF.');
            })->with([
                'none' => '<dest><indIEDest>1</indIEDest></dest>',
                'both' => '<dest><CNPJ>04840356000194</CNPJ><CPF>67422533048</CPF></dest>',
            ]);

            test('Should fail if the candidate is not an Element', function (mixed $candidate) {
                $sut = new ExactlyOneTagValidator(['CNPJ']);
                $sutResponse = $sut->check($candidate);
                expect($sutResponse->isFailure())->toBeTrue();
                expect($sutResponse->getError()->getMessage())->toBe('candidate must be an Element instance.');
            })->with([
                'string' => '<dest><CNPJ>04840356000194</CNPJ></dest>',
                'null' => null,
            ]);
        });
    });
});
