<?php

declare(strict_types=1);

namespace BradiApi\Tests\Doubles\Domain\Invoices\NFe;

use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Templates\DFeElementCollection;

final class FakeSortedDFeElementCollection extends DFeElementCollection
{
    public const string BASE_CLASS = FakeDFeElement::class;

    protected function collectionValidators(): array
    {
        return [];
    }

    protected function collectionSortingRule(): ?callable
    {
        return function (array $collection): array {
            usort(
                $collection,
                fn (FakeDFeElement $left, FakeDFeElement $right): int => strcmp((string) $right->value, (string) $left->value)
            );

            return $collection;
        };
    }

    protected function afterElementRemoval(DFeElement $element): void {}
}
