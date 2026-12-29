<?php

declare(strict_types=1);

namespace BradiApi\Tests\Doubles\Domain\Invoices\NFe;

use BradiApi\Domain\Invoices\Templates\DFeElementCollection;
use BradiApi\Domain\Xml\ValueObjects\Element;

final class FakeInvalidElementBaseClassDFeElementCollection extends DFeElementCollection
{
    protected const string BASE_CLASS = Element::class;
    protected const string FIELD_NAME = 'fakeTag';

    protected function collectionValidators(): array
    {
        return [];
    }

    protected function collectionItemValidators(): array
    {
        return [];
    }

    protected function sortCollectionRoutine(): void {}

    protected function afterItemRemovalRoutine(): void {}
}
