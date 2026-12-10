<?php

namespace Test\Lucinda\MVC\XmlTagsLists;

use Lucinda\MVC\XmlReader\Element;
use Lucinda\MVC\XmlTags\RouteInfo;
use Lucinda\MVC\XmlTagsLists\RoutesList;
use Lucinda\UnitTest\Validator\Arrays;
use Lucinda\UnitTest\Validator\Objects;

/**
 * Exercises Lucinda\MVC\XmlTagsLists\RoutesList through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class RoutesListTest
{
    /**
     * Checks routes list convert behavior
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function convert()
    {
        $element = new Element(
            simplexml_load_string(
                '<routes>
                    <route id="index" controller="Test\Lucinda\MVC\Support\DemoViewAwareController" view="home" format="json"/>
                    <route id="users" controller="Test\Lucinda\MVC\Support\DemoViewUnawareController" format="json"/>
                </routes>'
            )
        );

        $results = (new RoutesList(RouteInfo::class))->convert($element);

        return [
            (new Arrays($results))->assertSize(2),
            (new Arrays($results))->assertContainsKey("index"),
            (new Objects($results["index"]))->assertInstanceOf(RouteInfo::class)
        ];
    }
}
