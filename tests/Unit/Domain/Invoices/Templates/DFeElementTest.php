<?php

declare(strict_types=1);

use BradiApi\Domain\Common\ValueObjects\Result;
use BradiApi\Domain\Invoices\Templates\DFeElement;
use BradiApi\Domain\Xml\ValueObjects\Element;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeAttribute;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeAttributeWithFailingValueValidator;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeAttributeWithRequiredValueValidator;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeElement;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeElementWithEmptyFieldName;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeElementWithFailingAttributesValidator;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeElementWithFailingElementsValidator;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeElementWithFailingValueValidator;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeElementWithoutFieldName;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeGroupWithAttribute;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeGroupWithFailingAttribute;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeGroupWithFailingChild;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeGroupWithFailingParentAndChildren;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeGroupWithRequiredAttribute;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeDFeSequenceGroup;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeOtherDFeAttribute;
use BradiApi\Tests\Doubles\Domain\Invoices\NFe\FakeOtherDFeElement;
use BradiApi\Tests\TestCase;

describe('DFeElement', function () {
    beforeEach(function () {
        /** @var TestCase $this */
        $this->sut = new FakeDFeElement;
    });

    test('Should succeed if is declared', function () {
        $nameSpace = 'BradiApi\Domain\Invoices\Templates';
        $sut = $nameSpace . '\\DFeElement';
        expect(class_exists($sut))->toBeTrue();
    });

    test('Should be declared as abstract', function () {
        $sut = new ReflectionClass(DFeElement::class);
        expect($sut->isAbstract())->toBeTrue();
    });

    describe('properties', function () {
        describe('FIELD_NAME', function () {
            test('Should have the correct field name', function () {
                expect(FakeDFeElement::FIELD_NAME)->toBe('FakeTag');
            });
        });

        describe('CHILD_ELEMENTS_ON_SEQUENCE and CHILD_ATTRIBUTES_ON_SEQUENCE', function () {
            test('Should default to no declared sequence', function () {
                expect(FakeDFeElement::CHILD_ELEMENTS_ON_SEQUENCE)->toBe([]);
                expect(FakeDFeElement::CHILD_ATTRIBUTES_ON_SEQUENCE)->toBe([]);
            });

            test('Should expose the sequence declared by the concrete class', function () {
                expect(FakeDFeSequenceGroup::CHILD_ELEMENTS_ON_SEQUENCE)->toBe(['FakeTag', 'FakeOther']);
                expect(FakeDFeSequenceGroup::CHILD_ATTRIBUTES_ON_SEQUENCE)->toBe(['fakeAttr', 'otherAttr']);
            });
        });

        describe('$fieldURI', function () {
            test('Should build field URI from field name when no parent is provided', function () {
                expect($this->sut->fieldURI)->toBe('FakeTag');
            });

            test('Should build field URI by prefixing the parent field URI', function () {
                $sut = new FakeDFeElement('parentTag');
                expect($sut->fieldURI)->toBe('parentTag.FakeTag');
            });

            test('Should be a readonly string', function () {
                $reflection = new ReflectionClass(DFeElement::class);
                $sut = $reflection->getProperty('fieldURI');
                expect($sut->getType()->getName())->toBe('string');
                expect($sut->isReadOnly())->toBeTrue();
            });
        });

        describe('$value', function () {
            test('Should be declared', function () {
                expect($this->sut)->toHaveProperty('value');
            });

            test('Should be a nullable string', function () {
                $reflection = new ReflectionClass(DFeElement::class);
                $sut = $reflection->getProperty('value')->getType();
                expect($sut->getName())->toBe('string');
                expect($sut->allowsNull())->toBeTrue();
            });

            test('Should propagate the assigned value to the parsed source element', function () {
                $element = new Element;
                $element->parse('<FakeTag>hello</FakeTag>');
                $this->sut->parse($element);

                $this->sut->value = 'changed';

                expect($this->sut->toXML()->value)->toBe('changed');
                expect($element->value)->toBe('changed');
            });
        });
    });

    describe('methods', function () {
        describe('__construct()', function () {
            test('Should not throw when parent field URI is empty', function () {
                expect(fn () => new FakeDFeElement(''))
                    ->not->toThrow(Error::class);
            });

            test('Should throw a RuntimeException when FIELD_NAME is not defined', function () {
                expect(fn () => new FakeDFeElementWithoutFieldName)
                    ->toThrow(RuntimeException::class, 'must define a constant "FIELD_NAME"');
            });

            test('Should throw a RuntimeException when FIELD_NAME is empty', function () {
                expect(fn () => new FakeDFeElementWithEmptyFieldName)
                    ->toThrow(RuntimeException::class, 'must define a constant "FIELD_NAME"');
            });
        });

        describe('parse()', function () {
            test('Should set value property correctly', function () {
                $element = new Element;
                $element->parse('<FakeTag>hello</FakeTag>');

                $this->sut->parse($element);

                expect($this->sut->value)->toBe('hello');
            });

            test('Should return a successful Result holding itself', function () {
                $element = new Element;
                $element->parse('<FakeTag>hello</FakeTag>');

                $parsingResponse = $this->sut->parse($element);

                expect($parsingResponse)->toBeInstanceOf(Result::class);
                expect($parsingResponse->isSuccess())->toBeTrue();
                expect($parsingResponse->getData())->toBe($this->sut);
            });

            test('Should return a failure Result when the root tag does not match', function () {
                $element = new Element;
                $element->parse('<WrongTag>hello</WrongTag>');

                $parsingResponse = $this->sut->parse($element);

                expect($parsingResponse)->toBeInstanceOf(Result::class);
                expect($parsingResponse->isFailure())->toBeTrue();
            });

            test('Should return a failure Result when child tags are out of the declared sequence', function () {
                $element = new Element;
                $element->parse('<FakeSeq><FakeOther>secondValue</FakeOther><FakeTag>firstValue</FakeTag></FakeSeq>');

                $parsingResponse = (new FakeDFeSequenceGroup)->parse($element);

                expect($parsingResponse->isFailure())->toBeTrue();
            });

            test('Should succeed when child tags follow the declared sequence', function () {
                $element = new Element;
                $element->parse('<FakeSeq><FakeTag>firstValue</FakeTag><FakeOther>secondValue</FakeOther></FakeSeq>');

                $parsingResponse = (new FakeDFeSequenceGroup)->parse($element);

                expect($parsingResponse->isSuccess())->toBeTrue();
            });

            test('Should hydrate child element and attribute of a group', function () {
                $element = new Element;
                $element->parse('<FakeGroup fakeAttr="ABC123"><FakeTag>childValue</FakeTag></FakeGroup>');

                $sut = new FakeDFeGroupWithAttribute;
                $parsingResponse = $sut->parse($element);

                expect($parsingResponse->isSuccess())->toBeTrue();
                expect($sut->fakeAttr->value)->toBe('ABC123');
                expect($sut->fakeChild->value)->toBe('childValue');
            });

            test('Should return a failure Result when tag value validators fail', function () {
                $element = new Element;
                $element->parse('<FailingTag>hello</FailingTag>');

                $parsingResponse = (new FakeDFeElementWithFailingValueValidator)->parse($element);

                expect($parsingResponse)->toBeInstanceOf(Result::class)
                    ->and($parsingResponse->isFailure())->toBeTrue();
            });

            test('Should return a failure Result when tag attributes validators fail', function () {
                $element = new Element;
                $element->parse('<AttrFailTag>hello</AttrFailTag>');

                $parsingResponse = (new FakeDFeElementWithFailingAttributesValidator)->parse($element);

                expect($parsingResponse)->toBeInstanceOf(Result::class)
                    ->and($parsingResponse->isFailure())->toBeTrue();
            });

            test('Should return a failure Result when tag elements validators fail', function () {
                $element = new Element;
                $element->parse('<ElementsFailTag>hello</ElementsFailTag>');

                $parsingResponse = (new FakeDFeElementWithFailingElementsValidator)->parse($element);

                expect($parsingResponse)->toBeInstanceOf(Result::class)
                    ->and($parsingResponse->isFailure())->toBeTrue();
            });

            test('Should return a failure Result when child parsing fails during hydration', function () {
                $element = new Element;
                $element->parse('<FailGroup><FailingTag>hello</FailingTag></FailGroup>');

                $parsingResponse = (new FakeDFeGroupWithFailingChild)->parse($element);

                expect($parsingResponse)->toBeInstanceOf(Result::class)
                    ->and($parsingResponse->isFailure())->toBeTrue();
            });
        });

        describe('isValid()', function () {
            test('Should return success for a valid element with no children set', function () {
                $this->sut->value = 'hello';

                $validationResult = $this->sut->isValid();

                expect($validationResult->isSuccess())->toBeTrue()
                    ->and($validationResult->hasValue())->toBeFalse();
            });

            test('Should return success for an empty element when concrete validators allow it', function () {
                $validationResult = $this->sut->isValid();

                expect($validationResult->isSuccess())->toBeTrue();
            });

            test('Should return failure when parent validators fail', function () {
                $sut = new FakeDFeElementWithFailingValueValidator;

                $validationResult = $sut->isValid();

                expect($validationResult->isFailure())->toBeTrue()
                    ->and($validationResult->getError()->details[0]->field)->toBe('FailingTag')
                    ->and($validationResult->getError()->details[0]->messages)->toContain('Invalid value.');
            });

            test('Should propagate child element validation failures', function () {
                $sut = new FakeDFeGroupWithFailingChild;
                $sut->failingChild = new FakeDFeElementWithFailingValueValidator($sut->fieldURI);

                $validationResult = $sut->isValid();

                expect($validationResult->isFailure())->toBeTrue()
                    ->and($validationResult->getError()->details[0]->field)->toBe('FailGroup.FailingTag')
                    ->and($validationResult->getError()->details[0]->messages)->toContain('Invalid value.');
            });

            test('Should propagate child attribute validation failures', function () {
                $sut = new FakeDFeGroupWithFailingAttribute;
                $sut->failingAttribute = new FakeDFeAttributeWithFailingValueValidator($sut->fieldURI);
                $sut->failingAttribute->value = 'ABC123';

                $validationResult = $sut->isValid();

                expect($validationResult->isFailure())->toBeTrue()
                    ->and($validationResult->getError()->details[0]->field)->toBe('FailAttributeGroup.fakeAttr')
                    ->and($validationResult->getError()->details[0]->messages)->toContain('Invalid value.');
            });

            test('Should aggregate parent and child failures into one ApiError', function () {
                $sut = new FakeDFeGroupWithFailingParentAndChildren;
                $sut->failingChild = new FakeDFeElementWithFailingValueValidator($sut->fieldURI);
                $sut->failingAttribute = new FakeDFeAttributeWithFailingValueValidator($sut->fieldURI);

                $validationResult = $sut->isValid();
                $errorDetails = $validationResult->getError()->details;
                $errorFields = array_map(fn ($detail) => $detail->field, $errorDetails);

                expect($validationResult->isFailure())->toBeTrue()
                    ->and($errorFields)->toContain('FailAllGroup')
                    ->and($errorFields)->toContain('FailAllGroup.fakeAttr')
                    ->and($errorFields)->toContain('FailAllGroup.FailingTag')
                    ->and($errorDetails)->toHaveCount(3);
            });

            test('Should ignore optional children when they are not initialized or null', function () {
                $sut = new FakeDFeSequenceGroup;
                $sut->fakeAttr = null;
                $sut->first = null;

                $validationResult = $sut->isValid();

                expect($validationResult->isSuccess())->toBeTrue();
            });

            test('Should validate the latest assigned child values after parsing', function () {
                $element = new Element;
                $element->parse('<FailGroup/>');
                $sut = new FakeDFeGroupWithFailingChild;
                $sut->parse($element);
                $sut->failingChild = new FakeDFeElementWithFailingValueValidator($sut->fieldURI);

                $validationResult = $sut->isValid();

                expect($validationResult->isFailure())->toBeTrue()
                    ->and($validationResult->getError()->details[0]->field)->toBe('FailGroup.FailingTag');
            });

            test('Should propagate required-value attribute failures from child classes', function () {
                $sut = new FakeDFeGroupWithRequiredAttribute;
                $sut->requiredAttribute = new FakeDFeAttributeWithRequiredValueValidator($sut->fieldURI);
                $sut->requiredAttribute->value = '';

                $validationResult = $sut->isValid();

                expect($validationResult->isFailure())->toBeTrue()
                    ->and($validationResult->getError()->details[0]->field)->toBe('RequiredAttributeGroup.requiredAttr')
                    ->and($validationResult->getError()->details[0]->messages)->toContain('cannot be null.');
            });
        });

        describe('toXML()', function () {
            test('Should return an empty Element when there is no value and no child data', function () {
                expect($this->sut->toXML())->toBeInstanceOf(Element::class);
            });

            test('Should return an element named after FIELD_NAME once a value is assigned', function () {
                $this->sut->value = 'hello';

                $source = $this->sut->toXML();

                expect($source)->toBeInstanceOf(Element::class);
                expect($source->name)->toBe('FakeTag');
                expect($source->value)->toBe('hello');
            });

            test('Should return the very element instance given to parse', function () {
                $element = new Element;
                $element->parse('<FakeTag>hello</FakeTag>');

                $this->sut->parse($element);

                expect($this->sut->toXML())->toBe($element);
            });

            test('Should return the same instance across calls', function () {
                $this->sut->value = 'hello';

                expect($this->sut->toXML())->toBe($this->sut->toXML());
            });
        });

        describe('__toString()', function () {
            test('Should return an self close xml string when there is no value and no child data', function () {
                expect((string) $this->sut)->toBe('<FakeTag/>');
            });

            test('Should serialize xml string from cache when already set', function () {
                $this->sut->value = 'hello';

                expect((string) $this->sut)->toBe('<FakeTag>hello</FakeTag>');
            });

            test('Should return updated xml string after changing value directly DFeElement', function () {
                $element = new Element;
                $element->parse('<FakeTag>hello</FakeTag>');

                $this->sut->parse($element);
                $this->sut->value = 'updated';

                expect((string) $this->sut)->toBe('<FakeTag>updated</FakeTag>');
            });

            test('Should return updated parent xml string after changing value of child DFeElement', function () {
                $element = new Element;
                $element->parse('<FakeTag><FakeTag>hello</FakeTag></FakeTag>');

                $this->sut->parse($element);
                $this->sut->childElement->value = 'updated';

                expect((string) $this->sut)->toBe('<FakeTag><FakeTag>updated</FakeTag></FakeTag>');
            });

            test('Should replace child tag when the child property receives another DFeElement instance', function () {
                $element = new Element;
                $element->parse('<FakeTag><FakeTag>hello</FakeTag></FakeTag>');
                $this->sut->parse($element);

                $replacement = new FakeDFeElement;
                $replacement->value = 'other';
                $this->sut->childElement = $replacement;

                expect((string) $this->sut)->toBe('<FakeTag><FakeTag>other</FakeTag></FakeTag>');
            });

            test('Should remove child tag when an optional child property is set to null', function () {
                $element = new Element;
                $element->parse('<FakeTag><FakeTag>hello</FakeTag></FakeTag>');
                $this->sut->parse($element);
                $this->sut->childElement = null;

                expect((string) $this->sut)->toBe('<FakeTag/>');
            });

            test('Should keep tags that are not mapped as properties when a mapped child changes', function () {
                $element = new Element;
                $element->parse('<FakeGroup fakeAttr="ABC123"><FakeTag>childValue</FakeTag><unmapped>keep</unmapped></FakeGroup>');

                $sut = new FakeDFeGroupWithAttribute;
                $sut->parse($element);
                $sut->fakeChild->value = 'updated';

                expect((string) $sut)->toBe('<FakeGroup fakeAttr="ABC123"><FakeTag>updated</FakeTag><unmapped>keep</unmapped></FakeGroup>');
            });

            test('Should return the same xml string when serialized twice', function () {
                $element = new Element;
                $element->parse('<FakeGroup fakeAttr="ABC123"><FakeTag>childValue</FakeTag></FakeGroup>');

                $sut = new FakeDFeGroupWithAttribute;
                $sut->parse($element);

                expect((string) $sut)->toBe((string) $sut);
            });

            test('Should serialize special characters verbatim and keep value readable as assigned', function () {
                $this->sut->value = 'A&B';

                expect((string) $this->sut)->toBe('<FakeTag>A&B</FakeTag>');
                expect($this->sut->value)->toBe('A&B');
            });

            test('Should serialize group with child DFeElement', function () {
                $child = new FakeDFeElement;
                $child->value = 'childValue';

                $sut = new FakeDFeGroupWithAttribute;
                $sut->fakeAttr = new FakeDFeAttribute('FakeDFeGroupWithAttribute');
                $sut->fakeAttr->value = 'attrValue';
                $sut->fakeChild = $child;

                expect((string) $sut)->toBe('<FakeGroup fakeAttr="attrValue"><FakeTag>childValue</FakeTag></FakeGroup>');
            });

            test('Should include attribute in opening tag', function () {
                $attr = new FakeDFeAttribute('FakeDFeGroupWithAttribute');
                $attr->value = 'ABC123';

                $child = new FakeDFeElement('x');
                $child->value = 'childValue';

                $sut = new FakeDFeGroupWithAttribute;
                $sut->fakeAttr = $attr;
                $sut->fakeChild = $child;

                $result = (string) $sut;

                expect($result)->toStartWith('<FakeGroup fakeAttr="ABC123">');
            });

            test('Should return updated root xml string after changing value of child DFeAttribute', function () {
                $element = new Element;
                $element->parse('<FakeGroup fakeAttr="ABC123"><FakeTag>childValue</FakeTag></FakeGroup>');
                $sut = new FakeDFeGroupWithAttribute;
                $sut->parse($element);
                $sut->fakeAttr->value = 'CHANGED';

                expect((string) $sut)->toBe('<FakeGroup fakeAttr="CHANGED"><FakeTag>childValue</FakeTag></FakeGroup>');
            });

            test('Should return a child as self-closed tag when it is initialized but has no data', function () {
                $sut = new FakeDFeElement;
                $sut->value = 'parentValue';
                $sut->childElement = new FakeDFeElement;

                expect((string) $sut)->toBe('<FakeTag>parentValue<FakeTag/></FakeTag>');
            });

            test('Should skip optional child when not initialized', function () {
                $attr = new FakeDFeAttribute('FakeDFeGroupWithAttribute');
                $attr->value = 'attrValue';

                $child = new FakeDFeElement;
                $child->value = 'childValue';

                $sut = new FakeDFeGroupWithAttribute;
                $sut->fakeAttr = $attr;
                $sut->fakeChild = $child;
                // fakeOptionalChild is intentionally not initialized

                $result = (string) $sut;

                expect($result)->toBe('<FakeGroup fakeAttr="attrValue"><FakeTag>childValue</FakeTag></FakeGroup>');
            });

            test('Should skip optional child when null', function () {
                $attr = new FakeDFeAttribute('FakeDFeGroupWithAttribute');
                $attr->value = 'attrValue';

                $child = new FakeDFeElement;
                $child->value = 'childValue';

                $sut = new FakeDFeGroupWithAttribute;
                $sut->fakeAttr = $attr;
                $sut->fakeChild = $child;
                $sut->fakeOptionalChild = null;

                $result = (string) $sut;

                expect($result)->toBe('<FakeGroup fakeAttr="attrValue"><FakeTag>childValue</FakeTag></FakeGroup>');
            });

            test('Should throw Error when required DFeAttribute property is not initialized', function () {
                $sut = new FakeDFeGroupWithAttribute;
                // fakeAttr intentionally not initialized
                expect(fn () => $sut->fakeAttr)->toThrow(Error::class);
            });
        });

        describe('child sequence', function () {
            beforeEach(function () {
                /** @var TestCase $this */
                $this->sut = new FakeDFeSequenceGroup;
            });

            test('Should serialize children and attributes on sequence when built from scratch', function () {
                $second = new FakeOtherDFeElement;
                $second->value = 'secondValue';
                $otherAttr = new FakeOtherDFeAttribute('FakeSeq');
                $otherAttr->value = 'otherValue';
                $first = new FakeDFeElement;
                $first->value = 'firstValue';
                $fakeAttr = new FakeDFeAttribute('FakeSeq');
                $fakeAttr->value = 'fakeValue';

                $this->sut->first = $first;
                $this->sut->fakeAttr = $fakeAttr;
                $this->sut->second = $second;
                $this->sut->otherAttr = $otherAttr;

                expect((string) $this->sut)->toBe(
                    '<FakeSeq fakeAttr="fakeValue" otherAttr="otherValue"><FakeTag>firstValue</FakeTag><FakeOther>secondValue</FakeOther></FakeSeq>'
                );
            });

            test('Should reorder attributes parsed out of sequence', function () {
                $element = new Element;
                $element->parse('<FakeSeq otherAttr="otherValue" fakeAttr="fakeValue"><FakeTag>firstValue</FakeTag><FakeOther>secondValue</FakeOther></FakeSeq>');

                $this->sut->parse($element);

                expect((string) $this->sut)->toBe(
                    '<FakeSeq fakeAttr="fakeValue" otherAttr="otherValue"><FakeTag>firstValue</FakeTag><FakeOther>secondValue</FakeOther></FakeSeq>'
                );
            });

            test('Should place a child assigned after parse on its sequence position', function () {
                $element = new Element;
                $element->parse('<FakeSeq><FakeOther>secondValue</FakeOther></FakeSeq>');
                $this->sut->parse($element);

                $first = new FakeDFeElement;
                $first->value = 'firstValue';
                $this->sut->first = $first;

                expect((string) $this->sut)->toBe(
                    '<FakeSeq><FakeTag>firstValue</FakeTag><FakeOther>secondValue</FakeOther></FakeSeq>'
                );
            });

            test('Should keep tags that are not on the sequence at the end', function () {
                $element = new Element;
                $element->parse('<FakeSeq><unmapped>keep</unmapped><FakeTag>firstValue</FakeTag><FakeOther>secondValue</FakeOther></FakeSeq>');

                $this->sut->parse($element);

                expect((string) $this->sut)->toBe(
                    '<FakeSeq><FakeTag>firstValue</FakeTag><FakeOther>secondValue</FakeOther><unmapped>keep</unmapped></FakeSeq>'
                );
            });

            test('Should keep insertion order when the class declares no sequence', function () {
                $element = new Element;
                $element->parse('<FakeGroup fakeAttr="ABC123"><FakeTag>childValue</FakeTag></FakeGroup>');
                $sut = new FakeDFeGroupWithAttribute;
                $sut->parse($element);

                $optionalChild = new FakeOtherDFeElement;
                $optionalChild->value = 'later';
                $sut->fakeOptionalChild = $optionalChild;

                expect((string) $sut)->toBe(
                    '<FakeGroup fakeAttr="ABC123"><FakeTag>childValue</FakeTag><FakeOther>later</FakeOther></FakeGroup>'
                );
            });
        });
    });
});
