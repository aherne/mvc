<?php

namespace Lucinda\MVC\XmlTagsLists;

use Lucinda\MVC\Exceptions\ConfigurationException;

/**
 * Implements the blueprint for XML tag list traversal, where each sub-tag is
 * mapped by a class
 */
abstract class TagsLists
{
    /**
     * Fully qualified class constructed for each child XML tag
     */
    protected string $tagClass;

    /**
     * Sets class that will maps the XML tag
     *
     * @param string $tagClass Fully qualified class constructed for each child
     * XML tag
     * @throws ConfigurationException If required settings or dependencies are
     * missing or invalid
     */
    public function __construct(string $tagClass)
    {
        $expectedBaseClass = $this->getChildTagBaseClass();
        if (
            $tagClass !== $expectedBaseClass && !is_subclass_of(
                $tagClass,
                $expectedBaseClass
            )
        ) {
            throw new ConfigurationException(
                $tagClass . " must be a child of " . $expectedBaseClass
            );
        }
        $this->tagClass = $tagClass;
    }

    /**
     * Gets class expected to handle the subtag
     *
     * @return string Required base type of each mapped child-tag definition
     */
    abstract protected function getChildTagBaseClass(): string;
}
