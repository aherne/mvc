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
    /**
     * Resolver format used when no explicit format was requested
     */
    protected string $defaultFormat;
    /**
     * Route selected when no route identifier was supplied
     */
    protected string $defaultRoute;
    /**
     * Directory containing the configured view templates
     */
    protected string $viewsFolder;
    /**
     * File extension appended to view template names
     */
    protected string $viewsExtension;
    /**
     * Application version declared by configuration
     */
    protected string $version;

    /**
     * Reads <application> XML tag
     *
     * @param Element $element Parsed element whose attributes and children are
     * being processed
     */
    protected function parse(Element $element): void
    {
        $attributes = $element->getAttributes();
        $this->setDefaultFormat($attributes);
        $this->setDefaultRoute($attributes);
        $this->viewsFolder = $attributes["views_folder"] ?? "";
        $this->viewsExtension = $attributes["views_extension"] ?? "";
        $this->version = $attributes["version"] ?? "";
    }

    /**
     * Sets default response format
     *
     * @param array<string, string> $attributes XML or markup attributes indexed
     * by attribute name
     * @throws Exception If XML is misconfigured.
     */
    protected function setDefaultFormat(array $attributes): void
    {
        if (empty($attributes["default_format"])) {
            throw new Exception(
                "Attribute 'default_format' is mandatory for 'application' tag"
            );
        }
        $this->defaultFormat = $attributes["default_format"];
    }

    /**
     * Gets default response display format
     *
     * @return string Resolver format used when no explicit format was requested
     */
    public function getDefaultFormat(): string
    {
        return $this->defaultFormat;
    }

    /**
     * Sets default route id
     *
     * @param array<string, string> $attributes XML or markup attributes indexed
     * by attribute name
     * @throws Exception If XML is misconfigured.
     */
    protected function setDefaultRoute(array $attributes): void
    {
        if (empty($attributes["default_route"])) {
            throw new Exception(
                "Attribute 'default_route' is mandatory for 'application' tag"
            );
        }
        $this->defaultRoute = $attributes["default_route"];
    }

    /**
     * Gets default route id
     *
     * @return string Route selected when no route identifier was supplied
     */
    public function getDefaultRoute(): string
    {
        return $this->defaultRoute;
    }

    /**
     * Gets folder where views are located
     *
     * @return string Directory containing the configured view templates
     */
    public function getViewsFolder(): string
    {
        return $this->viewsFolder;
    }

    /**
     * Gets extension of view files
     *
     * @return string File extension appended to view template names
     */
    public function getViewsExtension(): string
    {
        return $this->viewsExtension;
    }

    /**
     * Gets application version.
     *
     * @return string Application version declared by configuration
     */
    public function getVersion(): string
    {
        return $this->version;
    }
}
