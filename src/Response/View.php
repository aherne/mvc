<?php

namespace Lucinda\MVC\Response;

/**
 * Compiles criterias that will be used in generating response body
 */
final class View
{
    /**
     * File or stream selected for this operation
     */
    private string $file = "";
    /**
     * Application view values indexed by variable name for template rendering
     *
     * @var array<int|string,mixed>
     */
    private array $data = [];

    /**
     * Constructs view
     *
     * @param array $data Application view values indexed by variable name for
     * template rendering
     * @param ?string $file File or stream selected for this operation
     */
    public function __construct(array $data, ?string $file = null)
    {
        $this->setData($data);
        if ($file!==null) {
            $this->setFile($file);
        }
    }

    /**
     * Sets path to template that will be the foundation of view
     *
     * @param string $path Filesystem path inspected or loaded by this operation
     */
    public function setFile(string $path): void
    {
        $this->file = $path;
    }

    /**
     * Gets path to template that will be the foundation of view
     *
     * @return string File or stream selected for this operation
     */
    public function getFile(): string
    {
        return $this->file;
    }
    
    /**
     * Set data that will be bound to template or will become the view itself
     *
     * @param array $data Application view values indexed by variable name for
     * template rendering
     */
    public function setData(array $data): void
    {
        $this->data = $data;
    }

    /**
     * Gets data that will be bound to template or will become the view itself.
     *
     * @return array<int | string, mixed> Application view values indexed by
     * variable name for template rendering
     */
    public function getData(): array
    {
        return $this->data;
    }
}
