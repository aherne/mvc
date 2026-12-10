<?php

namespace Test\Lucinda\MVC;

use Lucinda\MVC\Exceptions\ConfigurationException;
use Lucinda\MVC\Exceptions\FacetException;
use Lucinda\MVC\FacetRegistry;
use Lucinda\MVC\ReflectionInjector;
use Lucinda\UnitTest\Validator\Booleans;
use Lucinda\UnitTest\Validator\Objects;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\DemoAliasedFacet;
use Test\Lucinda\MVC\Support\DemoFacet;
use Test\Lucinda\MVC\Support\DemoFacetAlias;
use Test\Lucinda\MVC\Support\NeedsAliasedFacet;
use Test\Lucinda\MVC\Support\NeedsBuiltinParameter;
use Test\Lucinda\MVC\Support\NeedsDemoFacet;
use Test\Lucinda\MVC\Support\NeedsMissingFacet;
use Test\Lucinda\MVC\Support\NoDependencies;

/**
 * Exercises Lucinda\MVC\ReflectionInjector through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class ReflectionInjectorTest
{
    /**
     * Checks reflection injector create behavior
     *
     * Covers: builtin parameter should fail; must be a class/interface type;
     * missing facet should fail; Facet not available.
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function create()
    {
        $results = [];

        $registry = new FacetRegistry();
        $injector = new ReflectionInjector($registry);
        $results[] = (new Objects($injector->create(NoDependencies::class)))->assertInstanceOf(NoDependencies::class);

        $registry = new FacetRegistry();
        $facet = new DemoFacet();
        $registry->put($facet);
        $injector = new ReflectionInjector($registry);
        $object = $injector->create(NeedsDemoFacet::class);
        $results[] = (new Objects($object))->assertInstanceOf(NeedsDemoFacet::class);
        $results[] = (new Booleans($object->facet === $facet))->assertTrue();

        $registry = new FacetRegistry();
        $aliasedFacet = new DemoAliasedFacet();
        $registry->putAs(DemoFacetAlias::class, $aliasedFacet);
        $injector = new ReflectionInjector($registry);
        $object = $injector->create(NeedsAliasedFacet::class);
        $results[] = (new Booleans($object->facet === $aliasedFacet))->assertTrue();

        try {
            (new ReflectionInjector(new FacetRegistry()))->create(NeedsBuiltinParameter::class);
            $results[] = (new Strings(""))->assertNotEmpty("builtin parameter should fail");
        } catch (ConfigurationException $e) {
            $results[] = (new Strings($e->getMessage()))->assertContains("must be a class/interface type");
        }

        try {
            (new ReflectionInjector(new FacetRegistry()))->create(NeedsMissingFacet::class);
            $results[] = (new Strings(""))->assertNotEmpty("missing facet should fail");
        } catch (FacetException $e) {
            $results[] = (new Strings($e->getMessage()))->assertContains("Facet not available");
        }

        try {
            $injector->create('MissingFrameworkExceptionFixture');
            $results[] = (new Booleans(false))->assertTrue(
                'Missing class must fail'
            );
        } catch (\Lucinda\MVC\Exceptions\InstantiationException $error) {
            $results[] = (new Booleans(
                $error->getPrevious() instanceof \ReflectionException
            ))->assertTrue('Native reflection failure remains available');
        }
        return $results;
    }
}
