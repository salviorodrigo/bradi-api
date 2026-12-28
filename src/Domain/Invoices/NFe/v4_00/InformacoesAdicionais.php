<?php

declare(strict_types=1);

/**
 * MOC      7.0
 * #        17
 * ID       A01
 * Campo    infAdic
 * Desc     Grupo de Informações Adicionais da NF-e
 * Tam
 * OBS:
 */

namespace BradiApi\Domain\Invoices\NFe\v4_00;

use BradiApi\Domain\Common\Protocols\Validator;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\InformacoesAdicionaisFisco;
use BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects\InformacoesComplementaresContribuinte;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Traits\ValidatesDFeGroupElement;
use BradiApi\Domain\Invoices\Validators\AllowedTagsValidator;

final class InformacoesAdicionais extends DFeElement
{
    use ValidatesDFeGroupElement;

    public const string FIELD_NAME = 'infAdic';
    public const array CHILD_ELEMENTS_ON_SEQUENCE = ['infAdFisco', 'infCpl', 'obsCont', 'obsFisco', 'procRef'];

    public ?InformacoesAdicionaisFisco $infAdFisco;
    public ?InformacoesComplementaresContribuinte $infCpl;
    // public ?ObservacoesContribuinte $obsCont;
    // public ?ObservacoesFisco $obsFisco;
    // public ?ProcessoReferenciado $procRef;

    /** @return array<Validator> */
    protected function tagElementsValidators(): array
    {
        return [
            new AllowedTagsValidator(['infAdFisco', 'infCpl', 'obsCont', 'obsFisco', 'procRef']),
        ];
    }
}
