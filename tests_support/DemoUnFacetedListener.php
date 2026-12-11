<?php

namespace Test\Lucinda\MVC\Support;

use Lucinda\MVC\EventListener\UnFaceted;

/**
 * Exercises listener construction without registered facet dependencies
 */
final class DemoUnFacetedListener implements UnFaceted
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
