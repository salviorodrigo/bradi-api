<?php

declare(strict_types=1);

/**
 * MOC      7.0
 * #        98
 * ID       H01
 * Campo    det
 * Desc     Detalhamento de Produtos e Serviços
 * Tam      1-990
 * OBS:
 */

namespace BradiApi\Domain\Invoices\NFe\v4_00;

use BradiApi\Domain\Common\Protocols\Validator;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\NumeroItem;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Traits\ValidatesDFeGroupElement;
use BradiApi\Domain\Invoices\Validators\AllowedAttributesValidator;
use BradiApi\Domain\Invoices\Validators\AllowedTagsValidator;
use BradiApi\Domain\Invoices\Validators\RequiredAttributeValidator;
use BradiApi\Domain\Invoices\Validators\RequiredTagsValidator;

final class DetalhamentoItem extends DFeElement
{
    use ValidatesDFeGroupElement;

    public const string FIELD_NAME = 'det';
    public const array CHILD_ELEMENTS_ON_SEQUENCE = ['prod', 'imposto', 'impostoDevol'];
    public const array CHILD_ATTRIBUTES_ON_SEQUENCE = ['nItem'];

    public NumeroItem $nItem;
    public Produto $prod;
    public Imposto $imposto;

    protected function tagElementsValidators(): array
    {
        return [
            new RequiredTagsValidator(['prod', 'imposto']),
            new AllowedTagsValidator(['prod', 'imposto', 'impostoDevol', 'infAdProd']),
        ];
    }

    /** @return array<Validator> */
    protected function tagAttributesValidators(): array
    {
        return [
            new RequiredAttributeValidator(['nItem']),
            new AllowedAttributesValidator(['nItem']),
        ];
    }
}
