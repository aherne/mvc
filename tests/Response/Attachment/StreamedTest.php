<?php

namespace Test\Lucinda\MVC\Response\Attachment;

use Lucinda\UnitTest\Validator\Files;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\TestHelper;

/**
 * Exercises Lucinda\MVC\Response\Attachment\Streamed through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class StreamedTest
{
    /**
     * Checks streamed run behavior
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function run()
    {
        $file = TestHelper::createTempFile("abcdef");
        $result = TestHelper::runPhp(
            '$response = new \Lucinda\MVC\Response\Attachment\Streamed('.
            var_export($file, true).', true, 2);'.
            '$response->run();'
        );

        return [
            (new Strings((string) $result["status"]))->assertEquals("0"),
            (new Strings($result["output"]))->assertEquals("abcdef"),
            (new Files($file))->assertNotExists()
        ];
    }
}
