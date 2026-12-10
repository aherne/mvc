<?php

namespace Test\Lucinda\MVC\XmlTags;

use Lucinda\MVC\XmlReader\Element;
use Lucinda\MVC\XmlTags\ResolverInfo;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\DemoViewResolver;

/**
 * Exercises Lucinda\MVC\XmlTags\ResolverInfo through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class ResolverInfoTest
{
    /**
     * API instance retained across the assertions in this test case
     */
    private ResolverInfo $object;

    /**
     * Initializes the resolver info test case fixture and its retained inputs
     */
    public function __construct()
    {
        $this->object = new ResolverInfo(
            new Element(
                simplexml_load_string(
                    '<resolver format="json" class="Test\Lucinda\MVC\Support\DemoViewResolver"/>'
                )
            )
        );
    }

    /**
     * Checks resolver info get format behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getFormat()
    {
        return new Strings($this->object->getFormat())->assertEquals("json");
    }

    /**
     * Checks resolver info get view resolver behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getViewResolver()
    {
        return new Strings($this->object->getViewResolver())->assertEquals(DemoViewResolver::class);
    }
}
