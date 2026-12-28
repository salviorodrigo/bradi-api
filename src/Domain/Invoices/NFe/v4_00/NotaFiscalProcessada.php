<?php

declare(strict_types=1);

/**
 * MOC      7.0
 * ID       Z01
 * Campo    nfeProc
 * Desc     Nota Fiscal eletrônica processada
 * Tam
 * OBS:
 */

namespace BradiApi\Domain\Invoices\NFe\v4_00;

use BradiApi\Domain\Common\Protocols\Validator;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Traits\ValidatesDFeGroupElement;
use BradiApi\Domain\Invoices\Validators\AllowedAttributesValidator;
use BradiApi\Domain\Invoices\Validators\AllowedTagsValidator;
use BradiApi\Domain\Invoices\Validators\RequiredAttributeValidator;
use BradiApi\Domain\Invoices\Validators\RequiredTagsValidator;

final class NotaFiscalProcessada extends DFeElement
{
    use ValidatesDFeGroupElement;

    public const string FIELD_NAME = 'nfeProc';
    public const array CHILD_ELEMENTS_ON_SEQUENCE = ['NFe', 'protNFe'];
    public const array CHILD_ATTRIBUTES_ON_SEQUENCE = ['versao'];

    public NotaFiscal $NFe;
    public ProtocoloNotaFiscal $protNFe;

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
            new RequiredTagsValidator(['NFe', 'protNFe']),
            new AllowedTagsValidator(['NFe', 'protNFe']),
        ];
    }
}
