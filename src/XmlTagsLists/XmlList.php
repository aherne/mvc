<?php

namespace Lucinda\MVC\XmlTagsLists;

use Lucinda\MVC\XmlReader\Element;
use Lucinda\MVC\XmlTags\XmlElementInfo;

/**
 * Defines blueprint of turning a list of tags into an array of Element parsers
 */
interface XmlList
{
    /**
     * Converts Element received (encapsulating a parsed XML tag) into an array
     *
     * @param Element $element Parsed element whose attributes and children are
     * being processed
     * @return array<string, XmlElementInfo> Ordered values assembled by this
     * xml list
     */
    public function convert(Element $element): array;
}
