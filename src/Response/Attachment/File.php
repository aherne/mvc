<?php

namespace Lucinda\MVC\Response\Attachment;

use Lucinda\MVC\Exceptions\Response\Attachment\Exception;

use Lucinda\MVC\Response;

/**
 * Implements response by file to fully upload
 */
final class File implements Response
{
    /**
     * Verified file metadata used while delivering the attachment
     */
    private FileToUpload $fileToUpload;
    /**
     * Filesystem path used to open the selected file
     */
    private string $filePath;
    /**
     * Whether the temporary file is removed after delivery
     */
    private bool $cleanupAfter;

    /**
     * Sets up the class with file about to be outputed and whether or not to
     * delete it afterwards
     *
     * @param string $filePath Filesystem path used to open the selected file
     * @param bool $cleanupAfter Whether the temporary file is removed after
     * delivery
     */
    public function __construct(string $filePath, bool $cleanupAfter)
    {
        $this->fileToUpload = new FileToUpload($filePath);
        $this->filePath = $filePath;
        $this->cleanupAfter = $cleanupAfter;
    }

    
    /**
     * Executes attachment logic
     *
     * @return void No return value
     * @throws Exception If run cannot complete with the supplied dependencies
     */
    public function run(): void
    {
        header('Content-Type: '.$this->fileToUpload->getMimeType());
        header('Content-Disposition: attachment; filename="' . $this->fileToUpload->getSimpleName() . '"');
        header('Content-Length: '.$this->fileToUpload->getSize());
        try {
            $result = readfile($this->filePath);
            if ($result === false) {
                throw new Exception("File could not be read: ".$this->filePath);
            }
        } finally {            
            if ($this->cleanupAfter) {
                $this->fileToUpload->cleanup();
            }
        }        
        exit;
    }
}
