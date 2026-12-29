<?php

declare(strict_types=1);

namespace BradiApi\Domain\Invoices\Validators;

use BradiApi\Domain\Common\Protocols\Validator;
use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Xml\ValueObjects\Element;
use InvalidArgumentException;

final class ExactlyOneTagValidator implements Validator
{
    public function __construct(
        public readonly array $requiredTagsName,
    ) {}

    public function check(mixed $candidate): Result
    {
        if (! $candidate instanceof Element) {
            return Result::makeFailure(new InvalidArgumentException('candidate must be an Element instance.'));
        }

        $providedTagsName = $candidate->children->getKeys();
        $providedRequiredTags = array_intersect($this->requiredTagsName, $providedTagsName);

        if (count($providedRequiredTags) !== 1) {
            return Result::makeFailure(new InvalidArgumentException(sprintf(
                'Exactly one of the following tags must be informed: %s.',
                implode(', ', $this->requiredTagsName)
            )));
        }

        return Result::makeSuccess();
    }
}
