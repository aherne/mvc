<?php

namespace Test\Lucinda\MVC\Support;

/**
 * Exercises construction when the required facet has not been registered
 */
final class NeedsMissingFacet
{
    /**
     * Initializes the needs missing facet fixture and its retained inputs
     *
     * @param DemoFacet $facet Facet instance published under its type or an
     * explicit alias
     */
    public function __construct(
        /**
         * Facet instance published under its type or an explicit alias
         */
        public DemoFacet $facet
    ) {
    }
}
