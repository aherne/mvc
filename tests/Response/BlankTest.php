<?php

namespace Test\Lucinda\MVC\Response;

use Lucinda\MVC\Response\Blank;
use Lucinda\MVC\Response\Headers;
use Lucinda\MVC\Response\HttpStatus;
use Lucinda\UnitTest\Validator\Arrays;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\TestHelper;

/**
 * Exercises Lucinda\MVC\Response\Blank through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class BlankTest
{
    /**
     * Checks blank set header behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function setHeader()
    {
        $response = new Blank(HttpStatus::NO_CONTENT);
        $response->setHeader("X-Test", "value");
        $reflection = new \ReflectionProperty($response, "headers");
        /** @var Headers $headers */
        $headers = $reflection->getValue($response);
        return new Arrays($headers->get())->assertContainsKey("X-Test");
    }

    /**
     * Checks blank run behavior
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function run()
    {
        $result = TestHelper::runPhp(
            'new \Lucinda\MVC\Response\Blank(\Lucinda\MVC\Response\HttpStatus::NO_CONTENT);'.
            '(new \Lucinda\MVC\Response\Blank(\Lucinda\MVC\Response\HttpStatus::NO_CONTENT))->run();'
        );

        return [
            (new Strings((string) $result["status"]))->assertEquals("0"),
            (new Strings($result["output"]))->assertEmpty()
        ];
    }
}
