<?php

namespace Lucinda\MVC;

use Lucinda\MVC\XmlReader\Element;
use Lucinda\MVC\Exceptions\XmlReader\Exception as XMLException;

/**
 * Reads main XML tree
 */
final class XmlReader
{
    /**
     * Parsed XML element retained while configuration is read
     */
    protected \SimpleXMLElement $simpleXMLElement;
    /**
     * Base directory used to resolve relative XML include paths
     */
    private string $baseDirectory;

    /**
     * Reads XML supplied
     *
     * @param string $xmlFilePath Relative location of XML file containing
     * settings.
     * @throws XMLException If XML is misconfigured.
     */
    public function __construct(string $xmlFilePath)
    {
        $absolutePath = realpath($xmlFilePath);
        if ($absolutePath === false) {
            throw new XMLException("XML file not found: " . $xmlFilePath);
        }

        $this->baseDirectory = dirname($absolutePath);
        $this->simpleXMLElement = simplexml_load_file($absolutePath);
    }


    /**
     * Gets tag based on name from main XML root or referenced XML file if "ref"
     * attribute was set
     *
     * @param string $name Name identifying the selected entry
     * @return Element XML tag name selected from the configuration
     * @throws XMLException If XML is misconfigured.
     */
    public function getTag(string $name): Element
    {
        $xml = $this->simpleXMLElement->{$name};
        if (!$xml) {
            throw new XMLException("Tag not found in XML: " . $name);
        }
        $reference = (string) $xml["ref"];
        if (!$reference) {
            throw new XMLException(
                "It is mandatory for each root tag to reference a " .
                    "separate file: " . $name
            );
        }
        $xmlFilePath = $this->baseDirectory
            . DIRECTORY_SEPARATOR
            . $reference;
        $xmlFilePath = $xmlFilePath . ".xml";
        if (!file_exists($xmlFilePath)) {
            throw new XMLException("XML file not found: " . $xmlFilePath);
        }
        $subXML = simplexml_load_file($xmlFilePath);
        if (!$subXML) {
            throw new XMLException(
                "XML is unreadable or malformed: " . $xmlFilePath
            );
        }
        $returningXML = $subXML->{$name};
        if (!$returningXML) {
            throw new XMLException(
                "Root element is missing in " . $xmlFilePath . ": " . $name
            );
        }

        return new Element($returningXML);
    }

    /**
     * Checks if main XML has a tag
     *
     * @return bool True when the selected entry satisfies this presence check
     * @param string $name Name identifying the selected entry
     */
    public function hasTag(string $name): bool
    {
        $xml = $this->simpleXMLElement->{$name};
        return !empty($xml);
    }
}
