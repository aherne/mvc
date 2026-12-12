<?php

namespace Lucinda\MVC\Response;

/**
 * Contains the blueprint of view resolving
 */
interface ViewResolver extends Resolver
{
    /**
     * Resolves view into response body
     *
     * @param View $view View data and optional template selected for rendering
     * @return string Resolved resolve produced by this view resolver
     */
    public function resolve(View $view): string;
}
