<?php

declare(strict_types=1);

namespace BradiApi\Domain\Invoices\NFe\Validators;

use BradiApi\Domain\Common\Protocols\Validator;
use BradiApi\Domain\Common\ValueObjects\Result;
use InvalidArgumentException;

final class CollectionItemTypeValidator implements Validator
{
    public function __construct(private readonly string $collectionItemType) {}

    public function check(mixed $candidate): Result
    {
        if (! $candidate instanceof $this->collectionItemType) {
            return Result::makeFailure(new InvalidArgumentException(
                sprintf('must be an instance of "%s".', $this->collectionItemType)
            ));
        }

        return Result::makeSuccess();
    }
}
