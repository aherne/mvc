<?php

namespace Test\Lucinda\MVC\Response;

use Lucinda\MVC\Response\View;
use Lucinda\UnitTest\Validator\Arrays;
use Lucinda\UnitTest\Validator\Strings;

/**
 * Exercises Lucinda\MVC\Response\View through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class ViewTest
{
    /**
     * Checks view set file behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function setFile()
    {
        $view = new View([]);
        $view->setFile("admin");
        return new Strings($view->getFile())->assertEquals("admin");
    }

    /**
     * Checks view get file behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getFile()
    {
        return new Strings((new View([], "index"))->getFile())->assertEquals("index");
    }

    /**
     * Checks view set data behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function setData()
    {
        $view = new View([]);
        $view->setData(["test3" => "me3"]);
        return new Arrays($view->getData())->assertEquals(["test3" => "me3"]);
    }

    /**
     * Checks view get data behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getData()
    {
        return new Arrays((new View(["test1" => "me1", "test2" => "me2"], "index"))->getData())->assertEquals(
            ["test1" => "me1", "test2" => "me2"]
        );
    }
}
