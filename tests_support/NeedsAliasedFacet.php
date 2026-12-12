<?php

namespace Test\Lucinda\MVC\Support;

/**
 * Requires the alias type used by constructor-injection tests
 */
final class NeedsAliasedFacet
{
    /**
     * Initializes the needs aliased facet fixture and its retained inputs
     *
     * @param DemoFacetAlias $facet Facet instance published under its type or
     * an explicit alias
     */
    public function __construct(
        /**
         * Facet instance published under its type or an explicit alias
         */
        public DemoFacetAlias $facet
    ) {
    }
}
