<?php

declare(strict_types=1);

/**
 * MOC      7.0
 * #        164
 * ID       N01
 * Campo    ICMS
 * Desc     Grupo de Tributacao do ICMS
 * Tam      1-1
 * OBS:
 */

namespace BradiApi\Domain\Invoices\NFe\v4_00;

use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Traits\ValidatesDFeGroupElement;
use BradiApi\Domain\Invoices\Validators\AllowedTagsValidator;
use BradiApi\Domain\Invoices\Validators\ExactlyOneTagValidator;

final class IcmsProduto extends DFeElement
{
    use ValidatesDFeGroupElement;

    public const string FIELD_NAME = 'ICMS';
    public const array CHILD_ELEMENTS_ON_SEQUENCE = ['ICMS00', 'ICMS10', 'ICMS20', 'ICMS30', 'ICMS40', 'ICMS51', 'ICMS60', 'ICMS70', 'ICMS90', 'ICMSPart', 'ICMSST', 'ICMSSN101', 'ICMSSN102', 'ICMSSN201', 'ICMSSN202', 'ICMSSN500', 'ICMSSN900'];

    public ?Icms00 $ICMS00;
    // public ?Icms10 $ICMS10;
    // public ?Icms20 $ICMS20;
    // public ?Icms30 $ICMS30;
    // public ?Icms40 $ICMS40;
    // public ?Icms51 $ICMS51;
    // public ?Icms60 $ICMS60;
    // public ?Icms70 $ICMS70;
    // public ?Icms90 $ICMS90;
    // public ?IcmsPart $ICMSPart;
    // public ?IcmsST $ICMSST;
    // public ?IcmsSN101 $ICMSSN101;
    // public ?IcmsSN102 $ICMSSN102;
    // public ?IcmsSN201 $ICMSSN201;
    // public ?IcmsSN202 $ICMSSN202;
    // public ?IcmsSN500 $ICMSSN500;
    // public ?IcmsSN900 $ICMSSN900;

    protected function tagElementsValidators(): array
    {
        return [
            new ExactlyOneTagValidator(['ICMS00', 'ICMS10', 'ICMS20', 'ICMS30', 'ICMS40', 'ICMS51', 'ICMS60', 'ICMS70', 'ICMS90', 'ICMSPart', 'ICMSST', 'ICMSSN101', 'ICMSSN102', 'ICMSSN201', 'ICMSSN202', 'ICMSSN500', 'ICMSSN900']),
            new AllowedTagsValidator(['ICMS00', 'ICMS10', 'ICMS20', 'ICMS30', 'ICMS40', 'ICMS51', 'ICMS60', 'ICMS70', 'ICMS90', 'ICMSPart', 'ICMSST', 'ICMSSN101', 'ICMSSN102', 'ICMSSN201', 'ICMSSN202', 'ICMSSN500', 'ICMSSN900']),
        ];
    }
}
