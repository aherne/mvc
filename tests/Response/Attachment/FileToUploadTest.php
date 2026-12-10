<?php

namespace Test\Lucinda\MVC\Response\Attachment;

use Lucinda\MVC\Response\Attachment\FileToUpload;
use Lucinda\UnitTest\Validator\Files;
use Lucinda\UnitTest\Validator\Integers;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\TestHelper;

/**
 * Exercises Lucinda\MVC\Response\Attachment\FileToUpload through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class FileToUploadTest
{
    /**
     * Checks file to upload get mime type behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getMimeType()
    {
        $file = TestHelper::createTempFile("hello world");
        $object = new FileToUpload($file);
        $result = new Strings($object->getMimeType());
        unlink($file);
        return $result->assertNotEmpty();
    }

    /**
     * Checks file to upload get simple name behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getSimpleName()
    {
        $file = TestHelper::createTempFile("hello world");
        $object = new FileToUpload($file);
        $result = new Strings($object->getSimpleName());
        unlink($file);
        return $result->assertEquals(basename($file));
    }

    /**
     * Checks file to upload get size behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getSize()
    {
        $file = TestHelper::createTempFile("hello world");
        $object = new FileToUpload($file);
        $result = new Integers($object->getSize());
        unlink($file);
        return $result->assertEquals(11);
    }

    /**
     * Checks file to upload cleanup behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function cleanup()
    {
        $file = TestHelper::createTempFile("hello world");
        $object = new FileToUpload($file);
        $object->cleanup();
        return new Files($file)->assertNotExists();
    }
}
