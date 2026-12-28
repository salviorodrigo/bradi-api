<?php

declare(strict_types=1);

namespace BradiApi\Tests\Doubles\Domain\Invoices\NFe;

use BradiApi\Domain\Common\Protocols\Validator;
use BradiApi\Domain\Invoices\Templates\DFeElement;

final class FakeDFeGroupWithFailingParentAndChildren extends DFeElement
{
    public const string FIELD_NAME = 'FailAllGroup';

    public FakeDFeAttributeWithFailingValueValidator $failingAttribute;
    public FakeDFeElementWithFailingValueValidator $failingChild;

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
