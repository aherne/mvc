<?php

namespace Test\Lucinda\MVC\Support;

use Lucinda\MVC\RequestValidator;

/**
 * Supplies controlled request validation for application-dispatch tests
 */
final class DemoRequestValidator implements RequestValidator
{
    /**
     * Initializes the demo request validator fixture and its retained inputs
     *
     * @param string $route Configured route used to dispatch this request
     * @param string $format Resolver format identifier
     */
    public function __construct(
        /**
         * Configured route used to dispatch this request
         */
        private string $route,
        /**
         * Resolver format identifier
         */
        private string $format
    ) {
    }

    /**
     * Returns the retained route
     *
     * @return string Configured route used to dispatch this request
     */
    public function getRoute(): string
    {
        return $this->route;
    }

    /**
     * Returns the retained format
     *
     * @return string Resolver format identifier
     */
    public function getFormat(): string
    {
        return $this->format;
    }
}
