<?php

declare(strict_types=1);

/**
 * MOC      7.0
 * ID       XS01
 * Campo    Signature
 * Desc     Assinatura da Nota Fiscal eletrônica
 * Tam
 * OBS:
 */

namespace BradiApi\Domain\Invoices\NFe\v4_00;

use BradiApi\Domain\Common\Protocols\Validator;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Validators\AllowedAttributesValidator;
use BradiApi\Domain\Invoices\Validators\AllowedTagsValidator;
use BradiApi\Domain\Invoices\Validators\RequiredAttributeValidator;
use BradiApi\Domain\Invoices\Validators\RequiredTagsValidator;

final class Signature extends DFeElement
{
    public const string FIELD_NAME = 'Signature';
    public const array CHILD_ELEMENTS_ON_SEQUENCE = ['SignedInfo', 'SignatureValue', 'KeyInfo'];
    public const array CHILD_ATTRIBUTES_ON_SEQUENCE = ['xmlns'];

    // public SignedInfo $SignedInfo;
    // public SignatureValue $SignatureValue;
    // public KeyInfo $KeyInfo;

    /** @return array<Validator> */
    protected function tagValueValidators(): array
    {
        return [];
    }

    /** @return array<Validator> */
    protected function tagAttributesValidators(): array
    {
        return [
            new RequiredAttributeValidator(['xmlns']),
            new AllowedAttributesValidator(['xmlns']),
        ];
    }

    /** @return array<Validator> */
    protected function tagElementsValidators(): array
    {
        return [
            new RequiredTagsValidator(['SignedInfo', 'SignatureValue', 'KeyInfo']),
            new AllowedTagsValidator(['SignedInfo', 'SignatureValue', 'KeyInfo']),
        ];
    }
}
