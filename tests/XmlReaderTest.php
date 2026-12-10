<?php

namespace Test\Lucinda\MVC;

use Lucinda\MVC\XmlReader;
use Lucinda\MVC\XmlReader\Element;
use Lucinda\UnitTest\Validator\Booleans;
use Lucinda\UnitTest\Validator\Objects;
use Lucinda\UnitTest\Validator\Strings;

/**
 * Exercises Lucinda\MVC\XmlReader through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class XmlReaderTest
{
    /**
     * Checks xml reader get tag behavior
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function getTag()
    {
        $reader = new XmlReader(__DIR__."/fixtures/root.xml");
        $tag = $reader->getTag("application");

        return [
            (new Objects($tag))->assertInstanceOf(Element::class),
            (new Strings($tag->getName()))->assertEquals("application")
        ];
    }

    /**
     * Checks xml reader has tag behavior
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function hasTag()
    {
        $reader = new XmlReader(__DIR__."/fixtures/root.xml");
        return [
            (new Booleans($reader->hasTag("application")))->assertTrue(),
            (new Booleans($reader->hasTag("missing")))->assertFalse()
        ];
    }
}
