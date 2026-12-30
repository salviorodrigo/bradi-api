<?php

declare(strict_types=1);

/**
 * MOC      7.0
 * #        -
 * ID       N04
 * Campo    ICMS20
 * Desc     Grupo do ICMS 20
 * Tam
 * OBS:
 * Tributacao com reducao de base de calculo.
 */

namespace BradiApi\Domain\Invoices\NFe\v4_00;

use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Traits\ValidatesDFeGroupElement;
use BradiApi\Domain\Invoices\Validators\AllowedTagsValidator;
use BradiApi\Domain\Invoices\Validators\RequiredTagsValidator;

final class Icms20 extends DFeElement
{
    use ValidatesDFeGroupElement;

    public const string FIELD_NAME = 'ICMS20';
    public const array CHILD_ELEMENTS_ON_SEQUENCE = ['orig', 'CST', 'modBC', 'pRedBC', 'vBC', 'pICMS', 'vICMS', 'vBCFCP', 'pFCP', 'vFCP', 'vICMSDeson', 'motDesICMS'];

    // public Origem $orig;
    // public CodigoSituacaoTributaria $CST;
    // public ModalidadeBaseDeCalculo $modBC;
    // public PercentualReducaoBaseDeCalculo $pRedBC;
    // public ValorBaseDeCalculo $vBC;
    // public AliquotaICMS $pICMS;
    // public ValorICMS $vICMS;
    // public ValorBaseDeCalculoFCP $vBCFCP;
    // public AliquotaFCP $pFCP;
    // public ValorFCP $vFCP;
    // public ValorICMSDesonerado $vICMSDeson;
    // public MotivoDesoneracaoICMS $motDesICMS;

    protected function tagElementsValidators(): array
    {
        return [
            new RequiredTagsValidator(['orig', 'CST', 'modBC', 'pRedBC', 'vBC', 'pICMS', 'vICMS']),
            new AllowedTagsValidator(['orig', 'CST', 'modBC', 'pRedBC', 'vBC', 'pICMS', 'vICMS', 'vBCFCP', 'pFCP', 'vFCP', 'vICMSDeson', 'motDesICMS']),
        ];
    }
}
