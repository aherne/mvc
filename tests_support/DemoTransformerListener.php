<?php

namespace Test\Lucinda\MVC\Support;

use Lucinda\MVC\EventListener\UnFaceted;
use Lucinda\MVC\Response\Transformer\Transformer;

/**
 * Registers a controlled response transformer during dispatch
 */
final class DemoTransformerListener implements UnFaceted, Transformer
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
