<?php

namespace Test\Lucinda\MVC\Support;

use Lucinda\MVC\Response\Transformer\Body;

/**
 * Applies the controlled body transformation used by response tests
 */
final class DemoBodyTransformer implements Body
{
    /**
     * Transforms the controlled response body for transformer-order assertions
     *
     * @param string $source Source text consumed by the parser or conversion
     * operation
     * @return string Resolved transform produced by this demo body transformer
     */
    public function transform(string $source): string
    {
        return strtoupper($source);
    }
}
