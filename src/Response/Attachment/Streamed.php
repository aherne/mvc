<?php

namespace Lucinda\MVC\Response\Attachment;

use Lucinda\MVC\Exceptions\Response\Attachment\Exception;
use Lucinda\MVC\Response;

/**
 * Implements response by file to stream
 */
final class Streamed implements Response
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
     * Maximum bytes emitted per streamed chunk
     */
    private int $chunkSize;

    /**
     * Sets up the class with file about to be outputted and whether or not to
     * delete it afterwards
     *
     * @param string $filePath Filesystem path used to open the selected file
     * @param bool $cleanupAfter Whether the temporary file is removed after
     * delivery
     * @param int $chunkSize Maximum bytes emitted per streamed chunk
     * @throws Exception If   construct cannot complete with the supplied
     * dependencies
     */
    public function __construct(
        string $filePath,
        bool $cleanupAfter,
        int $chunkSize = 8192
    ) {
        if ($chunkSize < 1) {
            throw new Exception("Chunk size must be greater than zero");
        }

        $this->fileToUpload = new FileToUpload($filePath);
        $this->filePath = $filePath;
        $this->cleanupAfter = $cleanupAfter;
        $this->chunkSize = $chunkSize;
    }

    /**
     * Executes streamed attachment logic
     *
     * @return void No return value
     * @throws Exception If run cannot complete with the supplied dependencies
     */
    public function run(): void
    {
        header('Content-Type: ' . $this->fileToUpload->getMimeType());
        header(
            'Content-Disposition: attachment; filename="'
                . $this->fileToUpload->getSimpleName() . '"'
        );
        header('Accept-Ranges: none');

        $handle = fopen($this->filePath, 'rb');
        if ($handle === false) {
            throw new Exception("File could not be opened: " . $this->filePath);
        }

        try {
            while (!feof($handle)) {
                $buffer = fread($handle, $this->chunkSize);
                if ($buffer === false) {
                    throw new Exception(
                        "File could not be streamed: " . $this->filePath
                    );
                }

                echo $buffer;
                flush();
            }
        } finally {
            fclose($handle);

            if ($this->cleanupAfter) {
                $this->fileToUpload->cleanup();
            }
        }

        exit;
    }
}
