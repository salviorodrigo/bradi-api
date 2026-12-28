<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Invoices\Templates\DFeElementCollection;
use BradiApi\Domain\Xml\ValueObjects\Element;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeAfterRemovalHookDFeElementCollection;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeElement;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeElementCollection;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeSortedDFeElementCollection;
use BradiApi\Tests\TestCase;

describe('DFeElementCollection', function () {
    beforeEach(function () {
        /** @var TestCase $this */
        $this->sut = new FakeDFeElementCollection('FakeTag');
    });

    test('Should be declared as abstract', function () {
        $classReflection = new ReflectionClass(DFeElementCollection::class);

        expect($classReflection->isAbstract())->toBeTrue();
    });

    describe('::__construct()', function () {
        test('Should succeed when the child class declares BASE_CLASS and FIELD_NAME', function () {
            expect(fn () => new FakeDFeElementCollection('infNFe'))->not->toThrow(Throwable::class);
        });

        test('Should throw when BASE_CLASS constant is not defined in child class', function () {
            expect(fn () => new class extends DFeElementCollection
            {
                protected const string BASE_CLASS = '';

                protected const string FIELD_NAME = 'fakeTag';

                protected function collectionValidators(): array
                {
                    return [];
                }

                protected function afterElementRemoval(DFeElement $element): void {}
            })->toThrow(Exception::class, 'BASE_CLASS constant must be defined in the child class.');
        });

        test('Should throw when BASE_CLASS is not a subclass of DFeElement', function () {
            expect(fn () => new class extends DFeElementCollection
            {
                protected const string BASE_CLASS = Element::class;

                protected const string FIELD_NAME = 'fakeTag';

                protected function collectionValidators(): array
                {
                    return [];
                }

                protected function afterElementRemoval(DFeElement $element): void {}
            })->toThrow(Exception::class, 'BASE_CLASS must be a subclass of DFeElement.');
        });
    });

    describe('::parse()', function () {
        test('Should fail if the provided element does not contain at least one sut element', function () {
            $candidate = '<parentElement><childElement>value</childElement></parentElement>';
            $parentElement = new Element;
            $elementParsingResult = $parentElement->parse($candidate);
            if ($elementParsingResult->isFailure()) {
                $this->fail(json_encode($elementParsingResult->getError()));
            }

            $parseResult = $this->sut->parse($parentElement);
            expect($parseResult)->toBeInstanceOf(Result::class);
            if ($parseResult->isSuccess()) {
                $this->fail(json_encode($parseResult->getData()));
            }

            expect($parseResult->isFailure())->toBeTrue();
        });

        test('Should succeed parsing a parent element with a single sut element', function () {
            $candidate = '<parentElement><FakeTag>first</FakeTag></parentElement>';
            $parentElement = new Element;
            $elementParsingResult = $parentElement->parse($candidate);
            if ($elementParsingResult->isFailure()) {
                $this->fail(json_encode($elementParsingResult->getError()));
            }

            $parseResult = $this->sut->parse($parentElement);
            expect($parseResult)->toBeInstanceOf(Result::class);
            if ($parseResult->isFailure()) {
                $this->fail(json_encode($parseResult->getError()));
            }

            expect($parseResult->getData())->toBe($this->sut)
                ->and(count($this->sut->collection))->toBe(1)
                ->and($this->sut->collection[0])->toBeInstanceOf(FakeDFeElement::class)
                ->and($this->sut->collection[0]->value)->toBe('first');
        });

        test('Should succeed parsing a parent element with many sut elements', function () {
            $candidate = '<parentElement><FakeTag>first</FakeTag><FakeTag>second</FakeTag></parentElement>';
            $parentElement = new Element;
            $elementParsingResult = $parentElement->parse($candidate);
            if ($elementParsingResult->isFailure()) {
                $this->fail(json_encode($elementParsingResult->getError()));
            }

            $parseResult = $this->sut->parse($parentElement);
            expect($parseResult)->toBeInstanceOf(Result::class);
            if ($parseResult->isFailure()) {
                $this->fail(json_encode($parseResult->getError()));
            }

            expect(count($this->sut->collection))->toBe(2)
                ->and($this->sut->collection[0])->toBeInstanceOf(FakeDFeElement::class)
                ->and($this->sut->collection[1])->toBeInstanceOf(FakeDFeElement::class)
                ->and($this->sut->collection[0]->value)->toBe('first')
                ->and($this->sut->collection[1]->value)->toBe('second');
        });

        test('Should prefix the parent field URI on every parsed item', function () {
            $candidate = '<parentElement><FakeTag>first</FakeTag><FakeTag>second</FakeTag></parentElement>';
            $parentElement = new Element;
            $elementParsingResult = $parentElement->parse($candidate);
            if ($elementParsingResult->isFailure()) {
                $this->fail(json_encode($elementParsingResult->getError()));
            }
            $parseResult = $this->sut->parse($parentElement);
            expect($parseResult)->toBeInstanceOf(Result::class);
            if ($parseResult->isFailure()) {
                $this->fail(json_encode($parseResult->getError()));
            }
            expect($this->sut->collection[0]->fieldURI)->toBe('FakeTag.FakeTag');
        });

        test('Should ignore elements whose name differs from the BASE_CLASS FIELD_NAME', function () {
            $candidate = '<parentElement><FakeTag>first</FakeTag><WrongTag>second</WrongTag></parentElement>';
            $parentElement = new Element;

            $elementParsingResult = $parentElement->parse($candidate);
            if ($elementParsingResult->isFailure()) {
                $this->fail(json_encode($elementParsingResult->getError()));
            }

            $parseResult = $this->sut->parse($parentElement);
            expect($parseResult)->toBeInstanceOf(Result::class);
            if ($parseResult->isFailure()) {
                $this->fail(json_encode($parseResult->getError()));
            }

            expect(count($this->sut->collection))->toBe(1)
                ->and($this->sut->collection[0]->value)->toBe('first');
        });
    });

    describe('::add()', function () {
        test('Should append a DFeElement instance to the collection', function () {
            $element = new FakeDFeElement;
            $element->value = 'first';

            $this->sut->add($element);

            expect($this->sut->collection)->toHaveCount(1)
                ->and($this->sut->collection[0])->toBe($element)
                ->and($this->sut->toString())->toBe('<FakeTag>first</FakeTag>');
        });

        test('Should reject the same DFeElement instance more than once', function () {
            $element = new FakeDFeElement;
            $element->value = 'first';

            $this->sut->add($element);

            expect(fn () => $this->sut->add($element))
                ->toThrow(InvalidArgumentException::class, 'The same DFeElement instance is already present in this collection.');
        });
    });

    describe('::remove()', function () {
        test('Should remove a DFeElement instance from the collection', function () {
            $firstElement = new FakeDFeElement;
            $firstElement->value = 'first';
            $secondElement = new FakeDFeElement;
            $secondElement->value = 'second';

            $this->sut->add($firstElement);
            $this->sut->add($secondElement);

            $this->sut->remove($firstElement);

            expect($this->sut->collection)->toHaveCount(1)
                ->and($this->sut->collection[0])->toBe($secondElement)
                ->and($this->sut->toString())->toBe('<FakeTag>second</FakeTag>');
        });

        test('Should execute afterElementRemoval hook before syncing source XML', function () {
            $firstElement = new FakeDFeElement;
            $firstElement->value = 'first';
            $secondElement = new FakeDFeElement;
            $secondElement->value = 'second';

            $sut = new FakeAfterRemovalHookDFeElementCollection;

            $sut->add($firstElement);
            $sut->add($secondElement);
            $sut->elementToMutate = $secondElement;
            $sut->remove($firstElement);

            expect($sut->hookWasCalled)->toBeTrue()
                ->and($sut->toString())->toBe('<FakeTag>second-updated</FakeTag>');
        });

        test('Should throw when removing a DFeElement that is not present in the collection', function () {
            $registeredElement = new FakeDFeElement;
            $registeredElement->value = 'registered';
            $missingElement = new FakeDFeElement;
            $missingElement->value = 'missing';

            $this->sut->add($registeredElement);

            expect(fn () => $this->sut->remove($missingElement))
                ->toThrow(InvalidArgumentException::class, 'Cannot remove element from');
        });
    });

    describe('::sync()', function () {
        test('Should use custom ordering when child collection defines sync order rule', function () {
            $sortedCollection = new FakeSortedDFeElementCollection;
            $firstElement = new FakeDFeElement;
            $firstElement->value = 'a';
            $secondElement = new FakeDFeElement;
            $secondElement->value = 'c';
            $thirdElement = new FakeDFeElement;
            $thirdElement->value = 'b';

            $sortedCollection->add($firstElement);
            $sortedCollection->add($secondElement);
            $sortedCollection->add($thirdElement);

            expect($sortedCollection->toString())->toBe('<FakeTag>c</FakeTag><FakeTag>b</FakeTag><FakeTag>a</FakeTag>');
        });

        test('Should keep collection insertion order when no sync rule is defined', function () {
            $firstElement = new FakeDFeElement;
            $firstElement->value = 'a';
            $secondElement = new FakeDFeElement;
            $secondElement->value = 'c';
            $thirdElement = new FakeDFeElement;
            $thirdElement->value = 'b';

            $this->sut->add($firstElement);
            $this->sut->add($secondElement);
            $this->sut->add($thirdElement);

            expect($this->sut->toString())->toBe('<FakeTag>a</FakeTag><FakeTag>c</FakeTag><FakeTag>b</FakeTag>');
        });

        test('Should reflect child value changes when serializing after add', function () {
            $element = new FakeDFeElement;
            $element->value = 'first';
            $this->sut->add($element);

            $element->value = 'updated';

            expect($this->sut->toString())->toBe('<FakeTag>updated</FakeTag>');
        });

        test('Should keep an empty child node when the child source remains initialized', function () {
            $element = new FakeDFeElement;
            $element->value = 'first';
            $this->sut->add($element);

            $element->value = null;
            $this->sut->sync();

            expect($this->sut->toString())->toBe('<FakeTag/>');
        });
    });

    describe('::__toString()', function () {
        test('Should serialize every item of the collection in order', function () {
            $candidate = '<parentElement><FakeTag>first</FakeTag><WrongTag>second</WrongTag></parentElement>';
            $parentElement = new Element;

            $elementParsingResult = $parentElement->parse($candidate);
            if ($elementParsingResult->isFailure()) {
                $this->fail(json_encode($elementParsingResult->getError()));
            }

            $sutParsingResult = $this->sut->parse($parentElement);
            if ($sutParsingResult->isFailure()) {
                $this->fail(json_encode($sutParsingResult->getError()));
            }

            expect($this->sut->toString())->toBe('<FakeTag>first</FakeTag>');
        });

        test('Should serialize many items preserving the collection order', function () {
            $sut = new FakeDFeElementCollection('infNFe');
            $parentElement = new Element;
            $candidate = '<parentElement><FakeTag>first</FakeTag><FakeTag>second</FakeTag></parentElement>';

            $elementParsingResult = $parentElement->parse($candidate);
            if ($elementParsingResult->isFailure()) {
                $this->fail(json_encode($elementParsingResult->getError()));
            }

            $sutParsingResult = $sut->parse($parentElement);
            if ($sutParsingResult->isFailure()) {
                $this->fail(json_encode($sutParsingResult->getError()));
            }

            expect($sut->toString())->toBe('<FakeTag>first</FakeTag><FakeTag>second</FakeTag>');
        });

        test('Should return an empty string when nothing was parsed', function () {
            $sut = new FakeDFeElementCollection;

            expect($sut->toString())->toBe('');
        });
    });
});
