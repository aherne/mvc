<?php

namespace Test\Lucinda\MVC\Service;

use Lucinda\MVC\Response\View;
use Lucinda\MVC\Service\ViewDetector;
use Lucinda\UnitTest\Validator\Arrays;
use Lucinda\UnitTest\Validator\Objects;
use Lucinda\UnitTest\Validator\Strings;
use Test\Lucinda\MVC\Support\DemoApplication;
use Test\Lucinda\MVC\Support\DemoRequestValidator;

/**
 * Exercises Lucinda\MVC\Service\ViewDetector through its test cases
 *
 * Public test methods return assertions for their named scenarios. Retained
 * fixture objects are shared only within this test-class instance.
 */
class ViewDetectorTest
{
    /**
     * Checks view detector get view behavior
     *
     * @return list<\Lucinda\UnitTest\Result> Assertions reporting the observed
     * outcomes of this scenario
     */
    public function getView()
    {
        $application = new DemoApplication(dirname(__DIR__)."/fixtures/root.xml");
        $filledView = new View(["name" => "John"], "home");
        $detector = new ViewDetector($application, new DemoRequestValidator("index", "json"), $filledView);
        $view = $detector->getView();

        return [
            (new Objects($view))->assertInstanceOf(View::class),
            (new Strings($view->getFile()))->assertEquals("tests/fixtures/views/home.phtml"),
            (new Arrays($view->getData()))->assertContainsKey("name")
        ];
    }
}
