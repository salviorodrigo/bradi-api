<?php

declare(strict_types=1);

namespace BradiApi\Domain\Invoices\NFe\v4_00;

use BradiApi\Domain\Common\Protocols\Validator;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Validators\AllowedAttributesValidator;
use BradiApi\Domain\Invoices\Validators\AllowedTagsValidator;
use BradiApi\Domain\Invoices\Validators\RequiredAttributeValidator;
use BradiApi\Domain\Invoices\Validators\RequiredTagsValidator;

final class ProtocoloNotaFiscal extends DFeElement
{
    public const string FIELD_NAME = 'protNFe';
    public const array CHILD_ELEMENTS_ON_SEQUENCE = ['infProt', 'Signature'];
    public const array CHILD_ATTRIBUTES_ON_SEQUENCE = ['versao'];

    // public InformacoesProtocolo $infProt;
    // public ?Signature $Signature;

    /** @return array<Validator> */
    protected function tagValueValidators(): array
    {
        return [];
    }

    /** @return array<Validator> */
    protected function tagAttributesValidators(): array
    {
        return [
            new RequiredAttributeValidator(['versao']),
            new AllowedAttributesValidator(['versao']),
        ];
    }

    /** @return array<Validator> */
    protected function tagElementsValidators(): array
    {
        return [
            new RequiredTagsValidator(['infProt']),
            new AllowedTagsValidator(['infProt', 'Signature']),
        ];
    }
}
