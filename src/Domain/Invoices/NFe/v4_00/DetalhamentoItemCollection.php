<?php

declare(strict_types=1);

namespace BradiApi\Domain\Invoices\NFe\v4_00;

use BradiApi\Domain\Invoices\Templates\DFeElementCollection;
use BradiApi\Domain\Xml\Validators\MaxDFeCollectionSizeValidator;
use RuntimeException;

class DetalhamentoItemCollection extends DFeElementCollection
{
    protected const string BASE_CLASS = DetalhamentoItem::class;

    protected function collectionValidators(): array
    {
        return [
            new MaxDFeCollectionSizeValidator(990),
        ];
    }

    protected function collectionSortingRule(): ?callable
    {
        return function (array $collection): array {
            usort(
                $collection,
                fn (DetalhamentoItem $left, DetalhamentoItem $right): int => $this->resolveItemOrder($left) <=> $this->resolveItemOrder($right)
            );

            return $collection;
        };
    }

    private function resolveItemOrder(DetalhamentoItem $item): int
    {
        if (! isset($item->nItem) || $item->nItem->value === null || ! is_numeric($item->nItem->value)) {
            throw new RuntimeException(sprintf(
                'Unable to sort "%s": item nItem is missing or invalid (received "%s").',
                self::class,
                isset($item->nItem) ? (string) $item->nItem->value : 'unset'
            ));
        }

        return (int) $item->nItem->value;
    }
}
