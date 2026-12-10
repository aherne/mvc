<?php

namespace Lucinda\MVC;

use Lucinda\MVC\Exceptions\ConfigurationException;
use Lucinda\MVC\Exceptions\FacetException;
use Lucinda\MVC\Exceptions\InstantiationException;

/**
 * Implements a Facet constructor injector (for Controller, EventListener and
 * Response\ViewResolver instances)
 */
final class ReflectionInjector
{
    /**
     * Facet registry supplying constructor dependencies
     */
    private FacetRegistry $facets;
    
    /**
     * Initializes injector with registry
     *
     * @param FacetRegistry $facets Registry supplying facet instances to
     * reflected constructor parameters
     */
    public function __construct(FacetRegistry $facets)
    {
        $this->facets = $facets;
    }
    
    /**
     * Creates an instance and hydrates it with facets
     *
     * @param string $classToInstance Fully qualified class to construct using
     * registered facets
     * @return object Resolved create produced by this reflection injector
     */
    public function create(string $classToInstance): object
    {
        try {
            $rc = new \ReflectionClass($classToInstance);
        } catch (\ReflectionException $error) {
            throw new InstantiationException(
                'Cannot reflect class: ' . $classToInstance,
                0,
                $error
            );
        }
        $ctor = $rc->getConstructor();
        
        if (!$ctor || $ctor->getNumberOfParameters() === 0) {
            return $rc->newInstance();
        }
        
        $args = [];
        foreach ($ctor->getParameters() as $p) {
            $t = $p->getType();
            if (!$t instanceof \ReflectionNamedType || $t->isBuiltin()) {
                throw new ConfigurationException(
                    "Constructor param must be a class/interface type: {$classToInstance}::\$".$p->getName()
                );
            }
            
            $typeName = $t->getName();
            if (!$this->facets->has($typeName)) {
                throw new FacetException(
                    "Facet not available for {$classToInstance}::\$".$p->getName()." ($typeName)"
                );
            }
            
            $args[] = $this->facets->get($typeName);
        }
        
        return $rc->newInstanceArgs($args);
    }
}
