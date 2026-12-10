<?php
namespace Lucinda\MVC\XmlReader;

/**
 * Hides complexity of SimpleXMLElement from outside world by a simple wrapper
 */
final class Element
{
    /**
     * Name identifying the selected entry
     */
    private string $name;
    /**
     * XML or markup attributes indexed by attribute name
     *
     * @var array<string,string>
     */
    private array $attributes=[];
    /**
     * Ordered child nodes belonging to the current container
     *
     * @var array<string,Element[]>
     */
    private array $children=[];

    /**
     * Bootstraps the process.
     *
     * @param \SimpleXMLElement $node Parsed node being inspected or rendered
     */
    public function __construct(\SimpleXMLElement $node)
    {
        $this->setName($node);
        $this->setAttributes($node);
        $this->setChildren($node);
    }
    
    /**
     * Detects tag name
     *
     * @param \SimpleXMLElement $node Parsed node being inspected or rendered
     */
    private function setName(\SimpleXMLElement $node): void
    {
        $this->name = $node->getName();
    }
    
    /**
     * Gets tag name detected
     *
     * @return string Name identifying the selected entry
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Detects tag attributes
     *
     * @param \SimpleXMLElement $node Parsed node being inspected or rendered
     */
    private function setAttributes(\SimpleXMLElement $node): void
    {
        foreach ($node->attributes() as $k => $v) {
            $this->attributes[(string) $k] = (string) $v;
        }
    }
    
    /**
     * Gets tag attributes detected
     *
     * @return array<string,string> Attributes indexed by their source names
     */
    public function getAttributes(): array
    {
        return $this->attributes;
    }

    /**
     * Recursively detects tag children
     *
     * @param \SimpleXMLElement $node Parsed node being inspected or rendered
     */
    private function setChildren(\SimpleXMLElement $node): void
    {
        foreach ($node->children() as $child) {
            $this->children[$child->getName()][] = new Element($child);
        }
    }
    
    /**
     * Gets tag children detected as lists by child tag name
     *
     * @return array<string,Element[]> Child nodes in their source order
     */
    public function getChildren(): array
    {
        return $this->children;
    }
}