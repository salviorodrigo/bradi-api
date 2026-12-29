<?php

declare(strict_types=1);

/**
 * MOC      7.0
 * #        100
 * ID       I01
 * Campo    prod
 * Desc     Detalhamento de Produtos e Serviços
 * Tam      1-1
 * OBS:
 */

namespace BradiApi\Domain\Invoices\NFe\v4_00;

use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\CodigoBarras;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\CodigoFiscal;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\CodigoMercosul;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\CodigoProduto;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\DescricaoProduto;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\QuantidadeComercial;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\UnidadeComercial;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\ValorDesconto;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\ValorDespesasAcessorias;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\ValorFrete;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\ValorProduto;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\ValorSeguro;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\ValorUnitarioComercial;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Traits\ValidatesDFeGroupElement;
use BradiApi\Domain\Invoices\Validators\AllowedTagsValidator;
use BradiApi\Domain\Invoices\Validators\RequiredTagsValidator;

final class Produto extends DFeElement
{
    use ValidatesDFeGroupElement;

    public const string FIELD_NAME = 'prod';
    public const array CHILD_ELEMENTS_ON_SEQUENCE = ['cProd', 'cEAN', 'xProd', 'NCM', 'NVE', 'CEST', 'indEscala', 'CNPJFab', 'cBenef', 'EXTIPI', 'CFOP', 'uCom', 'qCom', 'vUnCom', 'vProd', 'cEANTrib', 'uTrib', 'qTrib', 'vUnTrib', 'vFrete', 'vSeg', 'vDesc', 'vOutro', 'indTot', 'DI', 'detExport', 'xPed', 'nItemPed', 'nFCI', 'rastro', 'veicProd', 'med', 'arma', 'comb', 'nRECOPI'];

    public CodigoProduto $cProd;
    public CodigoBarras $cEAN;
    public DescricaoProduto $xProd;
    public CodigoMercosul $NCM;
    // public ?CodigoAduaneiro $NVE;
    // public ?CodigoSubstituicaoTributariaProduto $CEST;
    // public ?IndicadorEscala $indEscala;
    // public ?CNPJFabricante $CNPJFab;
    // public ?CodigoBeneficioFiscal $cBenef;
    // public ?CodigoExTipi $EXTIPI;
    public CodigoFiscal $CFOP;
    public UnidadeComercial $uCom;
    public QuantidadeComercial $qCom;
    public ValorUnitarioComercial $vUnCom;
    public ValorProduto $vProd;
    // public ?CodigoBarrasTributavel $cEANTrib;
    // public ?UnidadeTributavel $uTrib;
    // public ?QuantidadeTributavel $qTrib;
    // public ?ValorUnitarioTributavel $vUnTrib;
    public ?ValorFrete $vFrete;
    public ?ValorSeguro $vSeg;
    public ?ValorDesconto $vDesc;
    public ?ValorDespesasAcessorias $vOutro;
    // public ?IndicadorTotalizacao $indTot;
    // public ?DeclaracaoImportacao $DI;
    // public ?DetalheExportacao $detExport;
    // public ?NumeroPedidoEmissor $xPed;
    // public ?NumeroItemPedidoEmissor $nItemPed;
    // public ?NumeroFci $nFCI;
    // public ?Rastro $rastro;
    // public ?VeiculoNovo $veicProd;
    // public ?Medicamento $med;
    // public ?Arma $arma;
    // public ?Combustivel $comb;
    // public ?NumeroRecopi $nRECOPI;

    protected function tagElementsValidators(): array
    {
        return [
            new RequiredTagsValidator(['cProd', 'cEAN', 'xProd', 'NCM', 'CFOP', 'uCom', 'qCom', 'vUnCom', 'vProd']),
            new AllowedTagsValidator(['cProd', 'cEAN', 'xProd', 'NCM', 'NVE', 'CEST', 'indEscala', 'CNPJFab', 'cBenef', 'EXTIPI', 'CFOP', 'uCom', 'qCom', 'vUnCom', 'vProd', 'cEANTrib', 'uTrib', 'qTrib', 'vUnTrib', 'vFrete', 'vSeg', 'vDesc', 'vOutro', 'indTot', 'DI', 'detExport', 'xPed', 'nItemPed', 'nFCI', 'rastro', 'veicProd', 'med', 'arma', 'comb', 'nRECOPI']),
        ];
    }
}
