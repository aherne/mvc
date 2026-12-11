<?php

namespace Test\Lucinda\MVC\Support;

use Lucinda\MVC\EventListener\Faceted;
use Lucinda\MVC\Facet;

/**
 * Captures the facet injected while a test listener is constructed
 */
final class DemoFacetedListener implements Faceted
{
    /**
     * Runs the controlled listener or controller used by dispatch assertions
     *
     * @return Facet Resolved run produced by this demo faceted listener
     */
    public function run(): Facet
    {
        return new DemoFacet();
    }
}
