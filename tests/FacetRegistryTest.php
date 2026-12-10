<?php

namespace Test\Lucinda\MVC;

use Lucinda\MVC\Exceptions\FacetException;
use Lucinda\MVC\FacetRegistry;
use Lucinda\UnitTest\Validator\Booleans;
use Lucinda\UnitTest\Validator\Objects;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\DemoAliasedFacet;
use Test\Lucinda\MVC\Support\DemoFacet;
use Test\Lucinda\MVC\Support\DemoFacetAlias;

/**
 * Exercises Lucinda\MVC\FacetRegistry through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class FacetRegistryTest
{
    /**
     * Checks facet registry put behavior
     *
     * Covers: duplicate facet should fail; only be injected once.
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function put()
    {
        $results = [];
        $registry = new FacetRegistry();
        $facet = new DemoFacet();
        $registry->put($facet);

        $results[] = (new Objects($registry->get(DemoFacet::class)))->assertInstanceOf(DemoFacet::class);

        try {
            $registry->put(new DemoFacet());
            $results[] = (new Strings(""))->assertNotEmpty("duplicate facet should fail");
        } catch (FacetException $e) {
            $results[] = (new Strings($e->getMessage()))->assertContains("only be injected once");
        }

        return $results;
    }

    /**
     * Checks facet registry put as behavior
     *
     * Covers: duplicate alias should fail; only be injected once.
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function putAs()
    {
        $results = [];
        $registry = new FacetRegistry();
        $facet = new DemoAliasedFacet();
        $registry->putAs(DemoFacetAlias::class, $facet);

        $results[] = (new Objects($registry->get(DemoFacetAlias::class)))->assertInstanceOf(DemoAliasedFacet::class);

        try {
            $registry->putAs(DemoFacetAlias::class, new DemoAliasedFacet());
            $results[] = (new Strings(""))->assertNotEmpty("duplicate alias should fail");
        } catch (FacetException $e) {
            $results[] = (new Strings($e->getMessage()))->assertContains("only be injected once");
        }

        return $results;
    }

    /**
     * Checks facet registry get behavior
     *
     * @return \Lucinda\UnitTest\Result Value selected by the supplied key, or
     * the operation-specific fallback
     */
    public function get()
    {
        $registry = new FacetRegistry();
        $facet = new DemoFacet();
        $registry->put($facet);
        return new Booleans($registry->get(DemoFacet::class) === $facet)->assertTrue();
    }

    /**
     * Checks facet registry has behavior
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function has()
    {
        $registry = new FacetRegistry();
        $registry->put(new DemoFacet());
        return [
            (new Booleans($registry->has(DemoFacet::class)))->assertTrue(),
            (new Booleans($registry->has("missing")))->assertFalse()
        ];
    }
}
