<?php

namespace Test\Lucinda\MVC\Support;

use Lucinda\MVC\Response;

/**
 * Supplies the response contract used by abstract MVC tests
 */
final class DemoResponse implements Response
{
    /**
     * Runs the controlled listener or controller used by dispatch assertions
     *
     * @return void
     */
    public function run(): void
    {
    }
}
