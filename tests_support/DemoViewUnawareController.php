<?php

namespace Test\Lucinda\MVC\Support;

use Lucinda\MVC\Controller\ViewUnaware;

/**
 * Supplies the response used by view-unaware controller tests
 */
final class DemoViewUnawareController implements ViewUnaware
{
    /**
     * Runs the controlled listener or controller used by dispatch assertions
     *
     * @return void
     */
    public function run(): void
    {
    }
}
