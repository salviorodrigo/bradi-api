<?php

declare(strict_types=1);

namespace BradiApi\Tests\Doubles\Domain\Invoices\NFe;

use BradiApi\Domain\Common\Protocols\Validator;
use BradiApi\Domain\Invoices\Templates\DFeAttribute;

final class FakeDFeAttributeWithFailingValueValidator extends DFeAttribute
{
    public const string FIELD_NAME = 'fakeAttr';

    /** @return array<Validator> */
    protected function attributeValueValidators(): array
    {
        return [new FakeFailingValidator];
    }
}
