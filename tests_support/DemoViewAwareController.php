<?php

namespace Test\Lucinda\MVC\Support;

use Lucinda\MVC\Controller\ViewAware;
use Lucinda\MVC\Response\View;

/**
 * Populates the controlled view used by view-aware dispatch tests
 */
final class DemoViewAwareController implements ViewAware
{
    /**
     * Runs the controlled listener or controller used by dispatch assertions
     *
     * @return View Resolved run produced by this demo view aware controller
     */
    public function run(): View
    {
        return new View(["controller" => "view-aware"], "home");
    }
}
