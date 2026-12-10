<?php

namespace Test\Lucinda\MVC;

use Lucinda\MVC\FacetCollection;
use Lucinda\MVC\Exceptions\FacetException;
use Lucinda\UnitTest\Validator\Arrays;
use Lucinda\UnitTest\Validator\Objects;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\DemoFacet;

/**
 * Exercises Lucinda\MVC\FacetCollection through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class FacetCollectionTest
{
    /**
     * Checks facet collection add behavior
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function add()
    {
        $collection = new FacetCollection();
        $facet = new DemoFacet();
        $collection->add("demo", $facet);
        $all = $collection->getAll();

        return [
            (new Arrays($all))->assertContainsKey("demo"),
            (new Objects($all["demo"]))->assertInstanceOf(DemoFacet::class)
        ];
    }

    /**
     * Checks facet collection get all behavior
     *
     * Covers: empty collection should fail; cannot be empty.
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function getAll()
    {
        $results = [];

        try {
            (new FacetCollection())->getAll();
            $results[] = (new Strings(""))->assertNotEmpty("empty collection should fail");
        } catch (FacetException $e) {
            $results[] = (new Strings($e->getMessage()))->assertContains("cannot be empty");
        }

        $collection = new FacetCollection();
        $collection->add("demo", new DemoFacet());
        $results[] = (new Arrays($collection->getAll()))->assertSize(1);

        return $results;
    }
}
