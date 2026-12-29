<?php

declare(strict_types=1);

namespace BradiApi\Domain\Invoices\NFe\Validators;

use BradiApi\Domain\Common\Protocols\Validator;
use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\Templates\DFeElementCollection;
use InvalidArgumentException;

final class UniquenessCollectionItemValidator implements Validator
{
    public function __construct(private readonly DFeElementCollection $dfeCollection) {}

    public function check(mixed $candidate): Result
    {
        if ($this->dfeCollection->exists($candidate)) {
            return Result::makeFailure(new InvalidArgumentException(
                'Item must be unique within the collection.'
            ));
        }

        return Result::makeSuccess();
    }
}
