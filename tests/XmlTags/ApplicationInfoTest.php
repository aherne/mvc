<?php

namespace Test\Lucinda\MVC\XmlTags;

use Lucinda\MVC\XmlReader\Element;
use Lucinda\MVC\XmlTags\ApplicationInfo;
use Lucinda\UnitTest\Validator\Strings;

/**
 * Exercises Lucinda\MVC\XmlTags\ApplicationInfo through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class ApplicationInfoTest
{
    /**
     * API instance retained across the assertions in this test case
     */
    private ApplicationInfo $object;

    /**
     * Initializes the application info test case fixture and its retained
     * inputs
     */
    public function __construct()
    {
        $this->object = new ApplicationInfo(
            new Element(
                simplexml_load_string(
                    '<application default_format="json" default_route="index" views_folder="views" views_extension="phtml" version="1.0.0"/>'
                )
            )
        );
    }

    /**
     * Checks application info get default format behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getDefaultFormat()
    {
        return new Strings($this->object->getDefaultFormat())->assertEquals("json");
    }

    /**
     * Checks application info get default route behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getDefaultRoute()
    {
        return new Strings($this->object->getDefaultRoute())->assertEquals("index");
    }

    /**
     * Checks application info get views folder behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getViewsFolder()
    {
        return new Strings($this->object->getViewsFolder())->assertEquals("views");
    }

    /**
     * Checks application info get views extension behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getViewsExtension()
    {
        return new Strings($this->object->getViewsExtension())->assertEquals("phtml");
    }

    /**
     * Checks application info get version behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getVersion()
    {
        return new Strings($this->object->getVersion())->assertEquals("1.0.0");
    }
}
