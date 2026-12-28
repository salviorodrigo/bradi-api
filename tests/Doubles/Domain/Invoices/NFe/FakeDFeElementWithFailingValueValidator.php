<?php

declare(strict_types=1);

namespace BradiApi\Tests\Doubles\Domain\Invoices\NFe;

use BradiApi\Domain\Common\Protocols\Validator;
use BradiApi\Domain\Invoices\Templates\DFeElement;

final class FakeDFeElementWithFailingValueValidator extends DFeElement
{
    public const string FIELD_NAME = 'FailingTag';

    /** @return array<Validator> */
    protected function tagValueValidators(): array
    {
        return [new FakeFailingValidator];
    }

    /** @return array<Validator> */
    protected function tagAttributesValidators(): array
    {
        return [];
    }

    /** @return array<Validator> */
    protected function tagElementsValidators(): array
    {
        return [];
    }
}
