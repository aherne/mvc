<?php

namespace Test\Lucinda\MVC\Response;

use Lucinda\MVC\Response\Console;
use Lucinda\MVC\Response\View;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\DemoBodyTransformer;
use Test\Lucinda\MVC\Support\DemoViewResolver;

/**
 * Exercises Lucinda\MVC\Response\Console through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class ConsoleTest
{
    /**
     * Checks console get exit code behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function getExitCode()
    {
        return new Strings((string) (new Console(7))->getExitCode())->assertEquals("7");
    }

    /**
     * Checks console set body behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function setBody()
    {
        $stream = fopen("php://temp", "w+");
        $response = new Console(0, $stream);
        $response->setBody("asd");
        $response->run();
        rewind($stream);
        return new Strings(stream_get_contents($stream))->assertEquals("asd");
    }

    /**
     * Checks console resolve behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function resolve()
    {
        $stream = fopen("php://temp", "w+");
        $response = new Console(0, $stream);
        $response->resolve(new View(["name" => "John"], "home"), new DemoViewResolver());
        $response->run();
        rewind($stream);
        return new Strings(stream_get_contents($stream))->assertContains("home:");
    }

    /**
     * Checks console transform body behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function transformBody()
    {
        $stream = fopen("php://temp", "w+");
        $response = new Console(0, $stream);
        $response->setBody("asd");
        $response->transformBody(new DemoBodyTransformer());
        $response->run();
        rewind($stream);
        return new Strings(stream_get_contents($stream))->assertEquals("ASD");
    }

    /**
     * Checks console run behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function run()
    {
        $stream = fopen("php://temp", "w+");
        $response = new Console(0, $stream);
        $response->run();
        rewind($stream);
        return new Strings(stream_get_contents($stream))->assertEmpty();
    }
}
