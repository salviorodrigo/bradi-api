<?php

declare(strict_types=1);

/**
 * MOC      7.0
 * #        -
 * ID       N03
 * Campo    ICMS10
 * Desc     Grupo do ICMS 10
 * Tam
 * OBS:
 * Tributacao com cobranca do ICMS por substituicao tributaria.
 */

namespace BradiApi\Domain\Invoices\NFe\v4_00;

use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Traits\ValidatesDFeGroupElement;
use BradiApi\Domain\Invoices\Validators\AllowedTagsValidator;
use BradiApi\Domain\Invoices\Validators\RequiredTagsValidator;

final class Icms10 extends DFeElement
{
    use ValidatesDFeGroupElement;

    public const string FIELD_NAME = 'ICMS10';
    public const array CHILD_ELEMENTS_ON_SEQUENCE = ['orig', 'CST', 'modBC', 'vBC', 'pICMS', 'vICMS', 'vBCFCP', 'pFCP', 'vFCP', 'modBCST', 'pMVAST', 'pRedBCST', 'vBCST', 'pICMSST', 'vICMSST', 'vBCFCPST', 'pFCPST', 'vFCPST'];

    // public Origem $orig;
    // public CodigoSituacaoTributaria $CST;
    // public ModalidadeBaseDeCalculo $modBC;
    // public ValorBaseDeCalculo $vBC;
    // public AliquotaICMS $pICMS;
    // public ValorICMS $vICMS;
    // public ValorICMSST $vICMSST;
    // public ValorBaseDeCalculoFCP $vBCFCP;
    // public AliquotaFCP $pFCP;
    // public ValorFCP $vFCP;
    // public ModalidadeBaseDeCalculoST $modBCST;
    // public ?PercentualMargemValorAdicionadoST $pMVAST;
    // public ?PercentualReducaoBaseDeCalculoST $pRedBCST;
    // public ValorBaseDeCalculoST $vBCST;
    // public AliquotaICMSST $pICMSST;
    // public ValorBaseDeCalculoFCPST $vBCFCPST;
    // public AliquotaFCPST $pFCPST;
    // public ValorFCPST $vFCPST;

    protected function tagElementsValidators(): array
    {
        return [
            new RequiredTagsValidator(['orig', 'CST', 'modBC', 'vBC', 'pICMS', 'vICMS', 'modBCST', 'vBCST', 'pICMSST', 'vICMSST', 'vBCFCP', 'pFCP', 'vFCP', 'vBCFCPST', 'pFCPST', 'vFCPST']),
            new AllowedTagsValidator(['orig', 'CST', 'modBC', 'vBC', 'pICMS', 'vICMS', 'modBCST', 'pMVAST', 'pRedBCST', 'vBCST', 'pICMSST', 'vICMSST', 'vBCFCP', 'pFCP', 'vFCP', 'vBCFCPST', 'pFCPST', 'vFCPST']),
        ];
    }
}
