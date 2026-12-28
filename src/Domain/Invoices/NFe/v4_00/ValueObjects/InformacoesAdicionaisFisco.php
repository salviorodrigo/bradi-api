<?php

declare(strict_types=1);

/**
 * MOC      7.0
 * ID       Z02
 * Campo    infAdFisco
 * Desc     Informações adicionais de interesse do Fisco
 * Tam      1-2000
 * OBS:
 */

namespace BradiApi\Domain\Invoices\NFe\v4_00\ValueObjects;

use BradiApi\Domain\Common\Validators\MaxStringLengthValidator;
use BradiApi\Domain\Common\Validators\MinStringLengthValidator;
use BradiApi\Domain\Common\Validators\NotNullValidator;
use BradiApi\Domain\Common\Validators\TextFormatValidator;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Traits\ValidatesDFeValueElement;

final class InformacoesAdicionaisFisco extends DFeElement
{
    use ValidatesDFeValueElement;

    public const string FIELD_NAME = 'infAdFisco';

    protected function tagValueValidators(): array
    {
        return [
            new NotNullValidator,
            new TextFormatValidator,
            new MaxStringLengthValidator(2000),
            new MinStringLengthValidator(1),
        ];
    }
}
