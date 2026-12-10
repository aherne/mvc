<?php

namespace Lucinda\MVC\Controller;

use Lucinda\MVC\Controller;
use Lucinda\MVC\Response\View;

/**
 * Requires that the outcome of the controller will return a View when ran
 */
interface ViewAware extends Controller
{
    /**
     * Executes controller and returns a view.
     *
     * @return View Resolved run produced by this view aware
     */
    function run(): View;
}
