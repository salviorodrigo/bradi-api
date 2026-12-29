<?php

declare(strict_types=1);

namespace BradiApi\Domain\Xml\Validators;

use BradiApi\Domain\Common\Protocols\Validator;
use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Xml\ValueObjects\Element;
use InvalidArgumentException;

class MaxDFeCollectionSizeValidator implements Validator
{
    public function __construct(private readonly string $fieldName, private readonly int $maxSize) {}

    public function check(mixed $candidate): Result
    {
        if (! $candidate instanceof Element) {
            return Result::makeFailure(new InvalidArgumentException('Candidate must be an Element::class.'));
        }

        $collectionSize = count($candidate->list($this->fieldName));
        if ($collectionSize > $this->maxSize) {
            return Result::makeFailure(new InvalidArgumentException("Collection size exceeds maximum of {$this->maxSize}. {$collectionSize} items given."));
        }

        return Result::makeSuccess();
    }
}
