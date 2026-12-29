<?php

declare(strict_types=1);

namespace BradiApi\Tests\Doubles\Domain\Invoices\NFe;

use BradiApi\Domain\Invoices\Templates\DFeElementCollection;

final class FakeAfterRemovalHookDFeElementCollection extends DFeElementCollection
{
    public const string BASE_CLASS = FakeDFeElement::class;

    public ?FakeDFeElement $elementToMutate = null;
    public bool $hookWasCalled = false;

    protected function collectionValidators(): array
    {
        return [];
    }

    protected function collectionItemValidators(): array
    {
        return [];
    }

    protected function sortCollectionRoutine(): void {}

    protected function afterItemRemovalRoutine(): void
    {
        $this->hookWasCalled = true;
        if ($this->elementToMutate === null) {
            return;
        }

        $this->elementToMutate->value = 'second-updated';
    }
}
