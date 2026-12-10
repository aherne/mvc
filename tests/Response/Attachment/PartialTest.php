<?php

namespace Test\Lucinda\MVC\Response\Attachment;

use Lucinda\UnitTest\Validator\Files;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\TestHelper;

/**
 * Exercises Lucinda\MVC\Response\Attachment\Partial through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class PartialTest
{
    /**
     * Checks partial run behavior
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function run()
    {
        $file = TestHelper::createTempFile("abcdef");
        $result = TestHelper::runPhp(
            '$response = new \Lucinda\MVC\Response\Attachment\Partial('.
            var_export($file, true).', "bytes=1-3", true);'.
            '$response->run();'
        );

        return [
            (new Strings((string) $result["status"]))->assertEquals("0"),
            (new Strings($result["output"]))->assertEquals("bcd"),
            (new Files($file))->assertNotExists()
        ];
    }
}
