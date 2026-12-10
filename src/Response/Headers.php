<?php

namespace Lucinda\MVC\Response;

use Lucinda\MVC\Exceptions\Response\Exception;

/**
 * Implements a HTTP headers collection
 */
final class Headers
{
    /**
     * Header values indexed by name
     *
     * @var array<string,string|array>
     */
    private array $headers = [];

    /**
     * Adds header to collection
     *
     * @param string $key Lookup key used to select the stored entry
     * @param string|array $value Value associated with the selected entry
     * @throws Exception If multi-headers are attempted, but they are empty
     */
    public function add(string $key, string|array $value): void
    {
        if (is_array($value) && (empty($value) || in_array("", $value))) {
            throw new Exception("Multi headers cannot be empty!");
        }
        $this->headers[$key] = $value;
    }

    /**
     * Gets values in collection
     *
     * @return array<string, string | array> Value selected by the supplied key,
     * or the operation-specific fallback
     */
    public function get(): array
    {
        return $this->headers;
    }

    /**
     * Sends headers to caller
     */
    public function send(): void
    {
        foreach ($this->headers as $name=>$value) {
            if (is_array($value)) {
                foreach ($value as $item) {
                    header($name.": ".$item);
                }
            } else {
                header($name.": ".$value);
            }
        }
    }
}

