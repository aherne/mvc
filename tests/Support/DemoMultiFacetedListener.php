<?php

namespace Test\Lucinda\MVC\Support;

use Lucinda\MVC\EventListener\MultiFaceted;
use Lucinda\MVC\FacetCollection;

/**
 * Publishes controlled facets while testing listener execution order
 */
final class DemoMultiFacetedListener implements MultiFaceted
{
    /**
     * Runs the controlled listener or controller used by dispatch assertions
     *
     * @return FacetCollection Resolved run produced by this demo multi faceted
     * listener
     */
    public function run(): FacetCollection
    {
        $collection = new FacetCollection();
        $collection->add("demo", new DemoFacet());
        return $collection;
    }
}
