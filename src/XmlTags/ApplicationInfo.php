<?php
namespace Lucinda\MVC\XmlTags;

use Lucinda\MVC\Facet;
use Lucinda\MVC\XmlReader\Element;
use Lucinda\MVC\Exceptions\XmlReader\Exception;

/**
 * Detects application information from <application> XML tag
 */
class ApplicationInfo extends XmlElementInfo implements Facet
{
    protected string $defaultFormat;
    protected string $defaultRoute;
    protected string $viewsFolder;
    protected string $viewsExtension;
    protected string $version;
     
    /**
     * Reads <application> XML tag
     * 
     * @param Element $element
     */
    protected function parse(Element $element): void
    {
        $attributes = $element->getAttributes();
        $this->setDefaultFormat($attributes);
        $this->setDefaultRoute($attributes);
        $this->viewsFolder = $attributes["views_folder"]??"";
        $this->viewsExtension = $attributes["views_extension"]??"";
        $this->version = $attributes["version"]??"";
    }

    /**
     * Sets default response format
     * 
     * @param array<string,string> $attributes
     * @throws Exception If XML is misconfigured.
     */
    protected function setDefaultFormat(array $attributes): void
    {
        if (empty($attributes["default_format"])) {
            throw new Exception("Attribute 'default_format' is mandatory for 'application' tag");
        }
        $this->defaultFormat = $attributes["default_format"];
    }
    
    /**
     * Gets default response display format
     *
     * @return string
     */
    public function getDefaultFormat(): string
    {
        return $this->defaultFormat;
    }

    /**
     * Sets default route id
     * 
     * @param array<string,string> $attributes
     * @throws Exception If XML is misconfigured.
     */
    protected function setDefaultRoute(array $attributes): void
    {
        if (empty($attributes["default_route"])) {
            throw new Exception("Attribute 'default_route' is mandatory for 'application' tag");
        }
        $this->defaultRoute = $attributes["default_route"];
    }
    
    /**
     * Gets default route id
     *
     * @return string
     */
    public function getDefaultRoute(): string
    {
        return $this->defaultRoute;
    }

    /**
     * Gets folder where views are located
     * 
     * @return string
     */
    public function getViewsFolder(): string
    {
        return $this->viewsFolder;
    }

    /**
     * Gets extension of view files
     * 
     * @return string
     */
    public function getViewsExtension(): string
    {
        return $this->viewsExtension;
    }

    /**
     * Gets application version.
     *
     * @return string
     */
    public function getVersion(): string
    {
        return $this->version;
    }    
}

