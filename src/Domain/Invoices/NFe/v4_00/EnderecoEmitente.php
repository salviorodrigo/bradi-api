<?php

declare(strict_types=1);

/**
 * MOC      7.0
 * #        34
 * ID       C05
 * Campo    enderEmit
 * Desc     Endereço do emitente
 * Tam
 * OBS:
 */

namespace BradiApi\Domain\Invoices\NFe\v4_00;

use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\Bairro;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\CodigoMunicipio;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\CodigoPais;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\CodigoPostal;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\ComplementoEndereco;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\Logradouro;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\NomeMunicipio;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\NomePais;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\NumeroEndereco;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\SiglaUnidadeFederativa;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\Telefone;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Traits\ValidatesDFeGroupElement;
use BradiApi\Domain\Invoices\Validators\AllowedTagsValidator;
use BradiApi\Domain\Invoices\Validators\RequiredTagsValidator;

final class EnderecoEmitente extends DFeElement
{
    use ValidatesDFeGroupElement;

    public const string FIELD_NAME = 'enderEmit';
    public const array CHILD_ELEMENTS_ON_SEQUENCE = ['xLgr', 'nro', 'xCpl', 'xBairro', 'cMun', 'xMun', 'UF', 'CEP', 'cPais', 'xPais', 'fone'];

    public Logradouro $xLgr;
    public NumeroEndereco $nro;
    public ?ComplementoEndereco $xCpl;
    public Bairro $xBairro;
    public CodigoMunicipio $cMun;
    public NomeMunicipio $xMun;
    public SiglaUnidadeFederativa $UF;
    public CodigoPostal $CEP;
    public ?CodigoPais $cPais;
    public ?NomePais $xPais;
    public ?Telefone $fone;

    protected function tagElementsValidators(): array
    {
        return [
            new RequiredTagsValidator(['xLgr', 'nro', 'xBairro', 'cMun', 'xMun', 'UF', 'CEP']),
            new AllowedTagsValidator(['xLgr', 'nro', 'xCpl', 'xBairro', 'cMun', 'xMun', 'UF', 'CEP', 'cPais', 'xPais', 'fone']),
        ];
    }
}
