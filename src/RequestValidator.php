<?php

namespace Lucinda\MVC;

/**
 * Defines blueprints of a request validator
 */
interface RequestValidator
{
    /**
     * Gets final route after validation process
     *
     * @return string Configured route used to dispatch this request
     */
    function getRoute(): string;

    /**
     * Gets final response format after validation process
     *
     * @return string Resolver format identifier
     */
    function getFormat(): string;
}