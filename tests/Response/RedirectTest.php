<?php

namespace Test\Lucinda\MVC\Response;

use Lucinda\MVC\Response\Redirect;
use Lucinda\UnitTest\Validator\Booleans;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\TestHelper;

/**
 * Exercises Lucinda\MVC\Response\Redirect through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class RedirectTest
{
    /**
     * Checks redirect set prevent caching behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function setPreventCaching()
    {
        $response = new Redirect("https://www.google.com");
        $response->setPreventCaching(true);
        $reflection = new \ReflectionProperty($response, "preventCaching");
        return new Booleans($reflection->getValue($response))->assertTrue();
    }

    /**
     * Checks redirect run behavior
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function run()
    {
        $result = TestHelper::runPhp(
            '(new \Lucinda\MVC\Response\Redirect("https://www.google.com"))->run();'
        );

        return [
            (new Strings((string) $result["status"]))->assertEquals("0"),
            (new Strings($result["output"]))->assertEmpty()
        ];
    }
}
