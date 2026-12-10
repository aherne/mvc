<?php

namespace Lucinda\MVC\EventListener;

use Lucinda\MVC\EventListener;
use Lucinda\MVC\Facet;

/**
 * Requires that the EventListener will return a Facet when ran
 */
interface Faceted extends EventListener
{
    /**
     * Executes event listener logic and returns created Facet
     *
     * @return Facet Resolved run produced by this faceted
     */
    function run(): Facet;
}