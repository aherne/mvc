<?php

namespace Test\Lucinda\MVC\XmlReader;

use Lucinda\MVC\XmlReader\Element;
use Lucinda\UnitTest\Validator\Arrays;
use Lucinda\UnitTest\Validator\Objects;
use Lucinda\UnitTest\Validator\Strings;

/**
 * Exercises Lucinda\MVC\XmlReader\Element through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class ElementTest
{
    /**
     * Parsed element whose attributes and children are being processed
     */
    private Element $element;

    /**
     * Initializes the element test case fixture and its retained inputs
     */
    public function __construct()
    {
        $this->element = new Element(
            simplexml_load_string('<root id="123"><child name="first"/><child name="second"/></root>')
        );
    }

    /**
     * Checks element get name behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getName()
    {
        return new Strings($this->element->getName())->assertEquals("root");
    }

    /**
     * Checks element get attributes behavior
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function getAttributes()
    {
        return [
            (new Arrays($this->element->getAttributes()))->assertContainsKey("id"),
            (new Strings($this->element->getAttributes()["id"]))->assertEquals("123")
        ];
    }

    /**
     * Checks element get children behavior
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function getChildren()
    {
        $children = $this->element->getChildren();
        return [
            (new Arrays($children))->assertContainsKey("child"),
            (new Arrays($children["child"]))->assertSize(2),
            (new Objects($children["child"][0]))->assertInstanceOf(Element::class)
        ];
    }
}
