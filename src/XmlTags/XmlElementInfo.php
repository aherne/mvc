<?php
namespace Lucinda\MVC\XmlTags;

use Lucinda\MVC\XmlReader\Element;
use Lucinda\MVC\Exceptions\XmlReader\Exception;

/**
 * Detects information from a XML tag origin
 */
abstract class XmlElementInfo
{
    /**
     * Parses information obtained from the XML tag
     *
     * @param Element $element Parsed element whose attributes and children are
     * being processed
     */
    public function __construct(Element $element)
    {
        $this->parse($element);
    }

    /**
     * Parses information obtained from the XML tag
     *
     * @param Element $element Parsed element whose attributes and children are
     * being processed
     * @throws Exception If XML is misconfigured.
     */
    abstract protected function parse(Element $element);
}
