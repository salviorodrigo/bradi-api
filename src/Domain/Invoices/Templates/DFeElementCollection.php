<?php

declare(strict_types=1);

namespace BradiApi\Domain\Invoices\Templates;

use BradiApi\Domain\Common\Protocols\ApiError;
use BradiApi\Domain\Common\Services\ValidationService;
use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\NFe\Validators\CollectionItemTypeValidator;
use BradiApi\Domain\Invoices\NFe\Validators\UniquenessCollectionItemValidator;
use BradiApi\Domain\Invoices\Validators\AtLeastOneTagValidator;
use BradiApi\Domain\Xml\ValueObjects\Element;
use Exception;
use InvalidArgumentException;

abstract class DFeElementCollection
{
    protected const string BASE_CLASS = '';

    public protected(set) array $collection = [];

    private ?Element $source;

    private ValidationService $validationService;

    final public function __construct(private readonly string $parentFieldURI = '')
    {
        $this->validationService = new ValidationService($this->parentFieldURI);

        if (class_exists(static::BASE_CLASS) === false) {
            throw new Exception('BASE_CLASS constant must be defined in the child class.');
        }

        if (is_subclass_of(static::BASE_CLASS, DFeElement::class) === false) {
            throw new Exception('BASE_CLASS must be a subclass of DFeElement.');
        }

        if ((static::BASE_CLASS)::FIELD_NAME === '') {
            throw new Exception('FIELD_NAME constant must be defined in the child base class.');
        }
    }

    /** @return Result<null|ApiError> */
    final public function parse(Element $parentElement): Result
    {
        $validationResult = $this->validateParentElement($parentElement);
        if ($validationResult->isFailure()) {
            return $validationResult;
        }

        $elementsCollection = [];
        $errorBag = [];
        foreach ($parentElement->list((static::BASE_CLASS)::FIELD_NAME) as $element) {
            $dfeElementParsingResult = (new (static::BASE_CLASS)($this->parentFieldURI))->parse($element);
            if ($dfeElementParsingResult->isFailure()) {
                $errorBag[] = $dfeElementParsingResult->getError();

                continue;
            }

            $parsedElement = $dfeElementParsingResult->getData();
            $validationResult = $this->validateCollectionItem($parsedElement);
            if ($validationResult->isFailure()) {
                $errorBag[] = $validationResult->getError();

                continue;
            }

            $elementsCollection[] = $parsedElement;
        }

        if (count($errorBag) > 0) {
            $firstError = array_shift($errorBag);

            return Result::makeFailure(
                array_reduce($errorBag, fn ($carry, $item) => $carry->merge($item), $firstError)
            );
        }

        $this->collection = $elementsCollection;
        $this->source = $parentElement;

        return Result::makeSuccess();
    }

    final public function toString(): string
    {
        $this->sync();

        if (isset($this->source) === false) {
            return '';
        }

        return array_reduce(
            $this->source->list((static::BASE_CLASS)::FIELD_NAME),
            fn (string $xmlString, Element $source) => $xmlString . (string) $source,
            ''
        );
    }

    public function sync(): void
    {
        if (! isset($this->source) && count($this->collection) === 0) {
            return;
        }

        $this->sortCollectionRoutine();

        if (! isset($this->source)) {
            $this->source = new Element;
            $this->source->name = (static::BASE_CLASS)::FIELD_NAME;
        }

        foreach ($this->source->list((static::BASE_CLASS)::FIELD_NAME) as $sourceElement) {
            $this->source->remove($sourceElement);
        }

        foreach ($this->collection as $element) {
            $this->source->add($element->toXML());
        }
    }

    /** @return Result<null|ApiError> */
    public function add(DFeElement $element): Result
    {
        $validationResponse = $this->validateCollectionItem($element);
        if ($validationResponse->isFailure()) {
            return $validationResponse;
        }

        $this->collection[] = $element;

        if (! isset($this->source)) {
            $this->source = new Element;
            $this->source->name = (static::BASE_CLASS)::FIELD_NAME;
        }

        $sourceElement = $element->toXML();
        if ($sourceElement !== null) {
            $this->source->add($sourceElement);
        }

        $this->sync();

        return Result::makeSuccess();
    }

    final public function remove(DFeElement $element): void
    {
        $elementIndex = $this->findElementIndex($element);
        if ($elementIndex === null) {
            throw new InvalidArgumentException(sprintf(
                'Cannot remove element from "%s": instance of "%s" is not present in collection.',
                static::class,
                $element::class
            ));
        }

        unset($this->collection[$elementIndex]);
        $this->collection = array_values($this->collection);

        $this->afterItemRemovalRoutine();

        $this->sync();
    }

    public function exists(DFeElement $element): bool
    {
        return $this->findElementIndex($element) !== null;
    }

    abstract protected function collectionValidators(): array;

    abstract protected function collectionItemValidators(): array;

    abstract protected function sortCollectionRoutine(): void;

    abstract protected function afterItemRemovalRoutine(): void;

    private function validateParentElement(Element $parentElement): Result
    {
        $validationSteps = [
            fn ($candidate) => $this->validateRootTag($candidate),
            fn ($candidate) => $this->validateCollection($candidate),
        ];

        foreach ($validationSteps as $validationService) {
            $validationResult = $validationService($parentElement);
            if ($validationResult->isFailure()) {
                return $validationResult;
            }
        }

        return Result::makeSuccess();
    }

    /** @return Result<null|ApiError> */
    private function validateRootTag(Element $parentElement): Result
    {
        $this->validationService->reset();
        $this->validationService->addValidator(new AtLeastOneTagValidator([(static::BASE_CLASS)::FIELD_NAME]));

        return $this->validationService->verify($parentElement);
    }

    private function validateCollection(Element $parentElement): Result
    {
        $this->validationService->reset();
        foreach ($this->collectionValidators() as $validator) {
            $this->validationService->addValidator($validator);
        }

        return $this->validationService->verify($parentElement);
    }

    private function validateCollectionItem(DFeElement $element): Result
    {
        $this->validationService->reset();
        $this->validationService->addValidator(new CollectionItemTypeValidator(static::BASE_CLASS));
        $this->validationService->addValidator(new UniquenessCollectionItemValidator($this));
        foreach ($this->collectionItemValidators() as $validator) {
            $this->validationService->addValidator($validator);
        }

        return $this->validationService->verify($element);
    }

    private function findElementIndex(DFeElement $element): ?int
    {
        foreach ($this->collection as $index => $registeredElement) {
            if ($registeredElement === $element) {
                return $index;
            }
        }

        return null;
    }

    final public function __toString(): string
    {
        return $this->toString();
    }
}
