<?php

declare(strict_types=1);

use BradiApi\Domain\Invoices\NFe\v4_00\IdentificacaoNotaFiscal;
use BradiApi\Domain\Invoices\Templates\DFeElement;

describe('IdentificacaoNotaFiscal', function () {
    test('extends DFeElement', function () {
        expect(is_subclass_of(IdentificacaoNotaFiscal::class, DFeElement::class))->toBeTrue();
    });

    test('defines expected metadata constants', function () {
        expect(IdentificacaoNotaFiscal::FIELD_NAME)->toBe('ide')
            ->and(IdentificacaoNotaFiscal::CHILD_ELEMENTS_ON_SEQUENCE)->toBe([
                'cUF',
                'cNF',
                'natOp',
                'mod',
                'serie',
                'nNF',
                'dhEmi',
                'dhSaiEnt',
                'tpNF',
                'idDest',
                'cMunFG',
                'tpImp',
                'tpEmis',
                'cDV',
                'tpAmb',
                'finNFe',
                'indFinal',
                'indPres',
                'indIntermed',
                'procEmi',
                'verProc',
                'dhCont',
                'xJust',
            ]);
    });

    test('declares cUF as a required DFeElement property', function () {
        $propertyType = (new ReflectionClass(IdentificacaoNotaFiscal::class))->getProperty('cUF')->getType();
        expect($propertyType)->toBeInstanceOf(ReflectionNamedType::class)
            ->and(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue()
            ->and($propertyType->allowsNull())->toBeFalse();
    });

    test('declares cNF as a required DFeElement property', function () {
        $propertyType = (new ReflectionClass(IdentificacaoNotaFiscal::class))->getProperty('cNF')->getType();
        expect($propertyType)->toBeInstanceOf(ReflectionNamedType::class)
            ->and(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue()
            ->and($propertyType->allowsNull())->toBeFalse();
    });

    test('declares natOp as a required DFeElement property', function () {
        $propertyType = (new ReflectionClass(IdentificacaoNotaFiscal::class))->getProperty('natOp')->getType();
        expect($propertyType)->toBeInstanceOf(ReflectionNamedType::class)
            ->and(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue()
            ->and($propertyType->allowsNull())->toBeFalse();
    });

    test('declares mod as a required DFeElement property', function () {
        $propertyType = (new ReflectionClass(IdentificacaoNotaFiscal::class))->getProperty('mod')->getType();
        expect($propertyType)->toBeInstanceOf(ReflectionNamedType::class)
            ->and(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue()
            ->and($propertyType->allowsNull())->toBeFalse();
    });

    test('declares serie as a required DFeElement property', function () {
        $propertyType = (new ReflectionClass(IdentificacaoNotaFiscal::class))->getProperty('serie')->getType();
        expect($propertyType)->toBeInstanceOf(ReflectionNamedType::class)
            ->and(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue()
            ->and($propertyType->allowsNull())->toBeFalse();
    });

    test('declares nNF as a required DFeElement property', function () {
        $propertyType = (new ReflectionClass(IdentificacaoNotaFiscal::class))->getProperty('nNF')->getType();
        expect($propertyType)->toBeInstanceOf(ReflectionNamedType::class)
            ->and(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue()
            ->and($propertyType->allowsNull())->toBeFalse();
    });

    test('declares dhEmi as a required DFeElement property', function () {
        $propertyType = (new ReflectionClass(IdentificacaoNotaFiscal::class))->getProperty('dhEmi')->getType();
        expect($propertyType)->toBeInstanceOf(ReflectionNamedType::class)
            ->and(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue()
            ->and($propertyType->allowsNull())->toBeFalse();
    });

    test('declares tpNF as a required DFeElement property', function () {
        $propertyType = (new ReflectionClass(IdentificacaoNotaFiscal::class))->getProperty('tpNF')->getType();
        expect($propertyType)->toBeInstanceOf(ReflectionNamedType::class)
            ->and(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue()
            ->and($propertyType->allowsNull())->toBeFalse();
    });

    test('declares idDest as a required DFeElement property', function () {
        $propertyType = (new ReflectionClass(IdentificacaoNotaFiscal::class))->getProperty('idDest')->getType();
        expect($propertyType)->toBeInstanceOf(ReflectionNamedType::class)
            ->and(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue()
            ->and($propertyType->allowsNull())->toBeFalse();
    });

    test('declares cMunFG as a required DFeElement property', function () {
        $propertyType = (new ReflectionClass(IdentificacaoNotaFiscal::class))->getProperty('cMunFG')->getType();
        expect($propertyType)->toBeInstanceOf(ReflectionNamedType::class)
            ->and(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue()
            ->and($propertyType->allowsNull())->toBeFalse();
    });

    test('declares tpEmis as a required DFeElement property', function () {
        $propertyType = (new ReflectionClass(IdentificacaoNotaFiscal::class))->getProperty('tpEmis')->getType();
        expect($propertyType)->toBeInstanceOf(ReflectionNamedType::class)
            ->and(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue()
            ->and($propertyType->allowsNull())->toBeFalse();
    });

    test('declares tpAmb as a required DFeElement property', function () {
        $propertyType = (new ReflectionClass(IdentificacaoNotaFiscal::class))->getProperty('tpAmb')->getType();
        expect($propertyType)->toBeInstanceOf(ReflectionNamedType::class)
            ->and(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue()
            ->and($propertyType->allowsNull())->toBeFalse();
    });

    test('declares finNFe as a required DFeElement property', function () {
        $propertyType = (new ReflectionClass(IdentificacaoNotaFiscal::class))->getProperty('finNFe')->getType();
        expect($propertyType)->toBeInstanceOf(ReflectionNamedType::class)
            ->and(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue()
            ->and($propertyType->allowsNull())->toBeFalse();
    });

    test('declares indFinal as a required DFeElement property', function () {
        $propertyType = (new ReflectionClass(IdentificacaoNotaFiscal::class))->getProperty('indFinal')->getType();
        expect($propertyType)->toBeInstanceOf(ReflectionNamedType::class)
            ->and(is_subclass_of($propertyType->getName(), DFeElement::class))->toBeTrue()
            ->and($propertyType->allowsNull())->toBeFalse();
    });

    test('fails validation when ide tag has attributes', function () {
        $result = $this->invokeValidation(
            IdentificacaoNotaFiscal::class,
            'validateTagAttributes',
            '<ide attribute="value"><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>'
        );

        expect($result->isFailure())->toBeTrue();
    });

    test('accepts xml with all required tags', function () {
        $result = $this->invokeValidation(
            IdentificacaoNotaFiscal::class,
            'validateTagElements',
            '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>'
        );

        expect($result->isSuccess())->toBeTrue();
    });

    test('accepts xml with all allowed tags', function () {
        $result = $this->invokeValidation(
            IdentificacaoNotaFiscal::class,
            'validateTagElements',
            '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><dhSaiEnt></dhSaiEnt><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><indIntermed></indIntermed><procEmi></procEmi><verProc></verProc><dhCont></dhCont><xJust></xJust></ide>'
        );

        expect($result->isSuccess())->toBeTrue();
    });

    test('rejects xml when cUF is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when cNF is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when natOp is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when mod is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when serie is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when nNF is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when dhEmi is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when tpNF is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when idDest is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when cMunFG is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when tpImp is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when tpEmis is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when cDV is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when tpAmb is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when finNFe is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><indFinal></indFinal><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when indFinal is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indPres></indPres><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when indPres is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><procEmi></procEmi><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when procEmi is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><verProc></verProc></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml when verProc is missing', function () {
        $result = $this->invokeValidation(IdentificacaoNotaFiscal::class, 'validateTagElements', '<ide><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><procEmi></procEmi></ide>');
        expect($result->isFailure())->toBeTrue();
    });

    test('rejects xml with unallowed tags', function () {
        $result = $this->invokeValidation(
            IdentificacaoNotaFiscal::class,
            'validateTagElements',
            '<ide><unallowed></unallowed><cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><dhSaiEnt></dhSaiEnt><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><indIntermed></indIntermed><procEmi></procEmi><verProc></verProc><dhCont></dhCont><xJust></xJust></ide>'
        );
        expect($result->isFailure())->toBeTrue();
    });

    test('fails validation when ide tag has text value', function () {
        $result = $this->invokeValidation(
            IdentificacaoNotaFiscal::class,
            'validateTagValue',
            '<ide>aValue<cUF></cUF><cNF></cNF><natOp></natOp><mod></mod><serie></serie><nNF></nNF><dhEmi></dhEmi><dhSaiEnt></dhSaiEnt><tpNF></tpNF><idDest></idDest><cMunFG></cMunFG><tpImp></tpImp><tpEmis></tpEmis><cDV></cDV><tpAmb></tpAmb><finNFe></finNFe><indFinal></indFinal><indPres></indPres><indIntermed></indIntermed><procEmi></procEmi><verProc></verProc><dhCont></dhCont><xJust></xJust></ide>'
        );
        expect($result->isFailure())->toBeTrue();
    });
});
