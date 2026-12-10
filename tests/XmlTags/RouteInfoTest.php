<?php

namespace Test\Lucinda\MVC\XmlTags;

use Lucinda\MVC\XmlReader\Element;
use Lucinda\MVC\XmlTags\RouteInfo;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\DemoViewAwareController;

/**
 * Exercises Lucinda\MVC\XmlTags\RouteInfo through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class RouteInfoTest
{
    /**
     * API instance retained across the assertions in this test case
     */
    private RouteInfo $object;

    /**
     * Initializes the route info test case fixture and its retained inputs
     */
    public function __construct()
    {
        $this->object = new RouteInfo(
            new Element(
                simplexml_load_string(
                    '<route id="index" controller="Test\Lucinda\MVC\Support\DemoViewAwareController" view="home" format="json"/>'
                )
            )
        );
    }

    /**
     * Checks route info get id behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getID()
    {
        return new Strings($this->object->getID())->assertEquals("index");
    }

    /**
     * Checks route info get controller behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getController()
    {
        return new Strings($this->object->getController())->assertEquals(DemoViewAwareController::class);
    }

    /**
     * Checks route info get view behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getView()
    {
        return new Strings($this->object->getView())->assertEquals("home");
    }

    /**
     * Checks route info get format behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getFormat()
    {
        return new Strings($this->object->getFormat())->assertEquals("json");
    }
}
