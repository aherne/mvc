<?php

namespace Test\Lucinda\MVC\Exceptions;

use Lucinda\MVC\Exceptions\ConfigurationException;
use Lucinda\MVC\Response\Console;
use Lucinda\MVC\Exceptions\TerminationException;
use Lucinda\UnitTest\Validator\Booleans;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\DemoResponse;

/**
 * Exercises Lucinda\MVC\Exceptions\TerminationException through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class TerminationExceptionTest
{
    /**
     * Checks termination exception get response behavior
     *
     * Covers: basic response should fail; should not be terminated abruptly.
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function getResponse()
    {
        $results = [];
        $response = new DemoResponse();
        $exception = new TerminationException($response);

        $results[] = (new Booleans($exception->getResponse() === $response))->assertTrue();

        try {
            new TerminationException(new Console());
            $results[] = (new Strings(""))->assertNotEmpty("basic response should fail");
        } catch (ConfigurationException $e) {
            $results[] = (new Strings($e->getMessage()))->assertContains("should not be terminated abruptly");
        }

        return $results;
    }
}
