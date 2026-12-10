<?php

namespace Test\Lucinda\MVC\Response;

use Lucinda\MVC\Response\ByStatus;
use Lucinda\MVC\Response\Headers;
use Lucinda\MVC\Response\HttpStatus;
use Lucinda\UnitTest\Validator\Arrays;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\TestHelper;

/**
 * Exercises Lucinda\MVC\Response\ByStatus through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class ByStatusTest
{
    /**
     * Checks by status set header behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function setHeader()
    {
        $response = new ByStatus(HttpStatus::BAD_REQUEST);
        $response->setHeader("X-Test", "value");
        $reflection = new \ReflectionProperty($response, "headers");
        /** @var Headers $headers */
        $headers = $reflection->getValue($response);
        return new Arrays($headers->get())->assertContainsKey("X-Test");
    }

    /**
     * Checks by status set body behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function setBody()
    {
        $response = new ByStatus(HttpStatus::BAD_REQUEST);
        $response->setBody("hello");
        $reflection = new \ReflectionProperty($response, "body");
        return new Strings((string) $reflection->getValue($response))->assertEquals("hello");
    }

    /**
     * Checks by status run behavior
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function run()
    {
        $result = TestHelper::runPhp(
            '$response = new \Lucinda\MVC\Response\ByStatus(\Lucinda\MVC\Response\HttpStatus::BAD_REQUEST);'.
            '$response->setBody("hello");'.
            '$response->run();'
        );

        return [
            (new Strings((string) $result["status"]))->assertEquals("0"),
            (new Strings($result["output"]))->assertEquals("hello")
        ];
    }
}
