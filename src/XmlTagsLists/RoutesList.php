<?php

namespace Lucinda\MVC\XmlTagsLists;

use Lucinda\MVC\XmlReader\Element;
use Lucinda\MVC\Exceptions\XmlReader\Exception;
use Lucinda\MVC\XmlTags\RouteInfo;

/**
 * Detects routes from <routes> XML tag
 */
final class RoutesList extends TagsLists implements XmlList
{
    /**
     * Converts Element received (encapsulating a parsed XML tag) into an array
     *
     * @param Element $element Parsed element whose attributes and children are
     * being processed
     * @return array<string, RouteInfo> Ordered values assembled by this routes
     * list
     * @throws Exception If convert cannot complete with the supplied
     * dependencies
     */
    public function convert(Element $element): array
    {
        $output = [];
        $list = $element->getChildren();
        if (empty($list["route"])) {
            throw new Exception(
                "At least one 'route' tag is mandatory for 'routes' children"
            );
        }
        $facetClass = $this->tagClass;
        foreach ($list["route"] as $info) {
            $info = new $facetClass($info);
            $output[$info->getID()] = $info;
        }
        return $output;
    }

    /**
     * Gets class expected to handle the subtag
     *
     * @return string Required base type of each mapped child-tag definition
     */
    protected function getChildTagBaseClass(): string
    {
        return RouteInfo::class;
    }
}
