<?php

namespace Test\Lucinda\MVC\Response;

use Lucinda\MVC\Response\Headers;
use Lucinda\MVC\Response\Http;
use Lucinda\MVC\Response\HttpStatus;
use Lucinda\MVC\Response\View;
use Lucinda\UnitTest\Validator\Arrays;
use Lucinda\UnitTest\Validator\Objects;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\DemoBodyTransformer;
use Test\Lucinda\MVC\Support\DemoViewResolver;

/**
 * Exercises Lucinda\MVC\Response\Http through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class HttpTest
{
    /**
     * Checks http set status behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function setStatus()
    {
        $response = new Http();
        $response->setStatus(HttpStatus::NOT_FOUND);
        $reflection = new \ReflectionProperty($response, "status");
        $status = $reflection->getValue($response);

        return new Objects($status)->assertInstanceOf(HttpStatus::class);
    }

    /**
     * Checks http set header behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function setHeader()
    {
        $response = new Http();
        $response->setHeader("Authorization", "Bearer asdf");
        $reflection = new \ReflectionProperty($response, "headers");
        /** @var Headers $headers */
        $headers = $reflection->getValue($response);

        return new Arrays($headers->get())->assertContainsKey("Authorization");
    }

    /**
     * Checks http run behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function run()
    {
        $response = new Http();
        ob_start();
        $response->run();
        $output = ob_get_clean();
        return new Strings($output)->assertEmpty();
    }

    /**
     * Checks http set body behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function setBody()
    {
        $response = new Http();
        $response->setBody("asd");
        ob_start();
        $response->run();
        $output = ob_get_clean();
        return new Strings($output)->assertEquals("asd");
    }

    /**
     * Checks http resolve behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function resolve()
    {
        $response = new Http();
        $response->resolve(new View(["name" => "John"], "home"), new DemoViewResolver());
        ob_start();
        $response->run();
        $output = ob_get_clean();
        return new Strings($output)->assertContains("home:");
    }

    /**
     * Checks http transform body behavior
     *
     * @return \Lucinda\UnitTest\Result Assertion result for the observed API
     * behavior
     */
    public function transformBody()
    {
        $response = new Http();
        $response->setBody("asd");
        $response->transformBody(new DemoBodyTransformer());
        ob_start();
        $response->run();
        $output = ob_get_clean();
        return new Strings($output)->assertEquals("ASD");
    }
}
