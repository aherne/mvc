<?php

namespace Test\Lucinda\MVC\Support;

/**
 * Requires the controlled facet used by constructor-injection tests
 */
final class NeedsDemoFacet
{
    /**
     * Initializes the needs demo facet fixture and its retained inputs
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
