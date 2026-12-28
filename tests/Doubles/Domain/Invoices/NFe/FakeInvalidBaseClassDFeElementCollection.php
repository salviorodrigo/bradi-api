<?php

declare(strict_types=1);

namespace BradiApi\Tests\Doubles\Domain\Invoices\NFe;

use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Templates\DFeElementCollection;

final class FakeInvalidBaseClassDFeElementCollection extends DFeElementCollection
{
    protected const string BASE_CLASS = '';
    protected const string FIELD_NAME = 'fakeTag';

    protected function collectionValidators(): array
    {
        return [];
    }

    protected function afterElementRemoval(DFeElement $element): void {}
}
