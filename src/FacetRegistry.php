<?php

namespace Lucinda\MVC;

use Lucinda\MVC\Exceptions\FacetException;

/**
 * Registry of facets handled by the MVC framework
 */
final class FacetRegistry
{
    /**
     * Injectable facet instances indexed by their registered type
     *
     * @var array<class-string, object>
     */
    private array $facets = [];

    /**
     * Puts facet in collection
     *
     * @param Facet $facet Facet instance published under its type or an
     * explicit alias
     * @return void No return value
     * @throws FacetException If put cannot complete with the supplied
     * dependencies
     */
    public function put(Facet $facet): void
    {
        if (isset($this->facets[$facet::class])) {
            throw new FacetException(
                "Facet can only be injected once: " . $facet::class
            );
        }
        $this->facets[$facet::class] = $facet;
    }

    /**
     * Puts facet in collection by id
     *
     * @param string $id Identifier used to locate the configured entry
     * @param Facet $facet Facet instance published under its type or an
     * explicit alias
     * @return void No return value
     * @throws FacetException If facet was already injected
     */
    public function putAs(string $id, Facet $facet): void
    {
        if (isset($this->facets[$id])) {
            throw new FacetException("Facet can only be injected once: " . $id);
        }
        $this->facets[$id] = $facet; // for interface aliases
    }

    /**
     * Attempts to get facet by its unique identifier (class name or id)
     *
     * @param string $type Class or value category expected by the operation
     * @return Facet Value selected by the supplied key, or the
     * operation-specific fallback
     */
    public function get(string $type): Facet
    {
        return $this->facets[$type];
    }

    /**
     * Checks if facet already exists in collection
     *
     * @return bool True when the selected entry satisfies this presence check
     * @param string $type Class or value category expected by the operation
     */
    public function has(string $type): bool
    {
        return isset($this->facets[$type]);
    }
}
