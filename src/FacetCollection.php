<?php

namespace Lucinda\MVC;

use Lucinda\MVC\Exceptions\FacetException;

/**
 * Implements a list of Facet (injectable) objects
 */
final class FacetCollection
{
    /**
     * Published facet instances indexed by explicit identifier
     */
    private array $facets = [];

    /**
     * Adds facet to collection
     *
     * @param string $key Unique identifier
     * @param Facet $facet Facet instance published under its type or an
     * explicit alias
     * @throws FacetException If add cannot complete with the supplied
     * dependencies
     */
    public function add(string $key, Facet $facet): void {
        if (isset($this->facets[$key])) {
            throw new FacetException("Facet already set for key: ".$key);
        }
        $this->facets[$key] = $facet;
    }

    /**
     * Gets all facets in collection
     *
     * @return array<string, Facet> Published facet instances indexed by
     * explicit identifier
     * @throws FacetException If get all cannot complete with the supplied
     * dependencies
     */
    public function getAll(): array {
        if (empty($this->facets)) {
            throw new FacetException("Facets collection cannot be empty!");
        }
        return $this->facets;
    }
}
