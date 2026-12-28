<?php

declare(strict_types=1);

/**
 * MOC      7.0
 * ID       A01
 * Campo    NFe
 * Desc     Nota Fiscal eletrônica
 * Tam
 * OBS:
 */

namespace BradiApi\Domain\Invoices\NFe\v4_00;

use BradiApi\Domain\Common\Protocols\Validator;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Traits\ValidatesDFeGroupElement;
use BradiApi\Domain\Invoices\Validators\AllowedTagsValidator;
use BradiApi\Domain\Invoices\Validators\RequiredTagsValidator;

final class NotaFiscal extends DFeElement
{
    use ValidatesDFeGroupElement;

    public const string FIELD_NAME = 'NFe';
    public const array CHILD_ELEMENTS_ON_SEQUENCE = ['infNFe', 'Signature'];

    public InformacoesNotaFiscal $infNFe;
    // public Signature $Signature;

    /** @return array<Validator> */
    protected function tagElementsValidators(): array
    {
        return [
            new RequiredTagsValidator(['infNFe', 'Signature']),
            new AllowedTagsValidator(['infNFe', 'Signature']),
        ];
    }
}
