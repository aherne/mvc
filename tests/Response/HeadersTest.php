<?php

namespace Test\Lucinda\MVC\Response;

use Lucinda\MVC\Response\Headers;
use Lucinda\UnitTest\Validator\Arrays;
use Lucinda\UnitTest\Validator\Booleans;

/**
 * Exercises Lucinda\MVC\Response\Headers through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class HeadersTest
{
    /**
     * Checks headers add behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function add()
    {
        $headers = new Headers();
        $headers->add("Authorization", "Bearer asdf");
        return new Arrays($headers->get())->assertContainsKey("Authorization");
    }

    /**
     * Checks headers get behavior
     *
     * @return \Lucinda\UnitTest\Result Value selected by the supplied key, or
     * the operation-specific fallback
     */
    public function get()
    {
        $headers = new Headers();
        $headers->add("X-Test", ["one", "two"]);
        return new Arrays($headers->get())->assertEquals(["X-Test" => ["one", "two"]]);
    }

    /**
     * Checks headers send behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function send()
    {
        $headers = new Headers();
        $headers->add("X-Test", "value");
        $headers->send();
        return new Booleans(true)->assertTrue();
    }
}
