<?php

namespace Test\Lucinda\MVC\Support;

/**
 * Exercises rejection of an unresolved built-in constructor parameter
 */
final class NeedsBuiltinParameter
{
    /**
     * Initializes the needs builtin parameter fixture and its retained inputs
     *
     * @param string $value Controlled value supplied by this test fixture
     */
    public function __construct(
        /**
         * Controlled value supplied by this test fixture
         */
        public string $value
    ) {
    }
}
