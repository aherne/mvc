<?php

namespace Lucinda\MVC\Response;

/**
 * Implements a response expected to be displayed in a console / terminal
 */
final class Console extends Basic
{
    /**
     * Process exit status associated with the console response
     */
    private int $exitCode;
    /**
     * Output stream receiving the console response
     *
     * @var resource
     */
    private $stream = STDOUT;

    /**
     * Prepares console response
     *
     * @param int $exitCode Process exit status associated with the console
     * response
     * @param mixed $stream Open stream receiving output
     */
    public function __construct(int $exitCode = 0, $stream = STDOUT)
    {
        $this->exitCode = $exitCode;
        $this->stream = $stream;
    }
    
    /**
     * Gets exit code set
     *
     * @return ?int Process exit status associated with the console response
     */
    public function getExitCode(): ?int
    {
        return $this->exitCode;
    }

    /**
     * Sends response body back to caller
     *
     * @param string $body Response body emitted to the caller
     */
    protected function emit(string $body): void
    {
        fwrite($this->stream, $body);
    }
}