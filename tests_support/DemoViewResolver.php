<?php

namespace Test\Lucinda\MVC\Support;

use Lucinda\MVC\Response\View;
use Lucinda\MVC\Response\ViewResolver;

/**
 * Converts the controlled view into test-observable response text
 */
final class DemoViewResolver implements ViewResolver
{
    /**
     * Resolves the selected input into its output representation
     *
     * @param View $view View data and optional template selected for rendering
     * @return string Resolved resolve produced by this demo view resolver
     */
    public function resolve(View $view): string
    {
        return $view->getFile() . ":" . json_encode($view->getData());
    }
}
