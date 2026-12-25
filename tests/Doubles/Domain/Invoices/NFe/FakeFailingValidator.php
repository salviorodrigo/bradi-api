<?php

declare(strict_types=1);

namespace BradiApi\Tests\Doubles\Domain\Invoices\NFe;

use BradiApi\Domain\Common\Protocols\Validator;
use BradiApi\Domain\Common\ValueObjects\Result;
use RuntimeException;

final class FakeFailingValidator implements Validator
{
    public function check(mixed $candidate): Result
    {
        return Result::makeFailure(new RuntimeException('Invalid value.'));
    }
}
