<?php

declare(strict_types=1);

namespace BradiApi\Domain\Invoices\Templates;

use BradiApi\Domain\Common\Protocols\ApiError;
use BradiApi\Domain\Common\Services\ValidationService;
use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\Validators\AtLeastOneTagValidator;
use BradiApi\Domain\Xml\ValueObjects\Element;
use Exception;
use InvalidArgumentException;
use RuntimeException;

abstract class DFeElementCollection
{
    protected const string BASE_CLASS = '';

    public private(set) array $collection = [];

    private ?Element $source;
    /** @var array<Element> */
    private array $sourceCollection {
        get {
            return $this->filterElements($this->source);
        }
    }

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

    /** @return Result<DFeElement|ApiError> */
    final public function parse(Element $parentElement): Result
    {
        $validationResult = $this->validateRootTag($parentElement);
        if ($validationResult->isFailure()) {
            return $validationResult;
        }

        $collection = $this->filterElements($parentElement);
        $validationResult = $this->validateCollection($collection);
        if ($validationResult->isFailure()) {
            return $validationResult;
        }

        foreach ($collection as $element) {
            $dfeElementParsingResult = (new (static::BASE_CLASS)($this->parentFieldURI))->parse($element);
            if ($dfeElementParsingResult->isFailure()) {
                return $dfeElementParsingResult;
            }

            $this->collection[] = $dfeElementParsingResult->getData();
        }

        $this->source = $parentElement;

        return Result::makeSuccess($this);
    }

    final public function toString(): string
    {
        $this->sync();

        if (isset($this->source) === false) {
            return '';
        }

        return array_reduce(
            $this->sourceCollection,
            fn (string $xmlString, Element $source) => $xmlString . (string) $source,
            ''
        );
    }

    public function sync(): void
    {
        if (! isset($this->source) && count($this->collection) === 0) {
            return;
        }

        $this->sortCollection();

        if (! isset($this->source)) {
            $this->source = new Element;
            $this->source->name = (static::BASE_CLASS)::FIELD_NAME;
        }

        foreach ($this->sourceCollection as $sourceElement) {
            $this->source->remove($sourceElement);
        }

        foreach ($this->collection as $element) {
            $sourceElement = $element->toXML();
            if ($sourceElement === null) {
                continue;
            }

            $this->source->add($sourceElement);
        }
    }

    public function add(DFeElement $element): void
    {
        if ($this->exists($element)) {
            throw new InvalidArgumentException('The same DFeElement instance is already present in this collection.');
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

        $this->afterElementRemoval($element);

        $this->sync();
    }

    public function exists(DFeElement $element): bool
    {
        return $this->findElementIndex($element) !== null;
    }

    abstract protected function collectionValidators(): array;

    protected function collectionSortingRule(): ?callable
    {
        return null;
    }

    abstract protected function afterElementRemoval(DFeElement $element): void;

    /** @return Result<null|ApiError> */
    final protected function validateRootTag(Element $parentElement): Result
    {
        $this->validationService->reset();
        $this->validationService->addValidator(new AtLeastOneTagValidator([(static::BASE_CLASS)::FIELD_NAME]));

        return $this->validationService->verify($parentElement);
    }

    final protected function validateCollection(array $elements): Result
    {
        $this->validationService->reset();
        foreach ($this->collectionValidators() as $validator) {
            $this->validationService->addValidator($validator);
        }

        return $this->validationService->verify($elements);
    }

    private function filterElements(Element $parentElement): array
    {
        if (is_array($parentElement->{(static::BASE_CLASS)::FIELD_NAME})) {
            return $parentElement->{(static::BASE_CLASS)::FIELD_NAME};
        }

        return [$parentElement->{(static::BASE_CLASS)::FIELD_NAME}];

    }

    private function sortCollection(): void
    {
        $sortRule = $this->collectionSortingRule();
        if ($sortRule === null) {
            return;
        }

        $sortedCollection = $sortRule($this->collection);
        foreach ($sortedCollection as $item) {
            if (! $item instanceof DFeElement) {
                throw new RuntimeException(sprintf(
                    'Collection sorting rule for "%s" must return only DFeElement instances.',
                    static::class
                ));
            }
        }

        $this->collection = $sortedCollection;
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
