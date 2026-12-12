<?php

namespace Lucinda\MVC\Response;

use Lucinda\MVC\Exceptions\Response\Exception;
use Lucinda\MVC\Response;
use Lucinda\MVC\Response\Attachment\Partial;

/**
 * Implements a HTTP status only response with optional body
 */
final class ByStatus implements Response
{
    /**
     * Outcome or HTTP status selected for the response
     */
    private HttpStatus $status;
    /**
     * Header values indexed by name
     */
    protected Headers $headers;
    /**
     * Response body emitted to the caller
     */
    private ?string $body = null;
    /**
     * Sets HTTP status of response
     *
     * @param HttpStatus $status Outcome or HTTP status selected for the
     * response
     * @throws Exception If HTTP statuses are already covered by separate
     * response classes
     */
    public function __construct(HttpStatus $status)
    {
        if (in_array($status->value, Blank::SUPPORTED_STATUSES)) {
            throw new Exception(
                "For " . $status->value . " http status use this class: "
                    . Blank::class
            );
        } elseif (in_array($status->value, Partial::SUPPORTED_STATUSES)) {
            throw new Exception(
                "For " . $status->value . " http status use this class: "
                    . Partial::class
            );
        } elseif (in_array($status->value, Redirect::SUPPORTED_STATUSES)) {
            throw new Exception(
                "For " . $status->value . " http status use this class: "
                    . Redirect::class
            );
        }
        $this->status = $status;
        $this->headers = new Headers();
    }

    /**
     * Sets response header
     *
     * @param string $key Lookup key used to select the stored entry
     * @param string|string[] $value Value associated with the selected entry
     * @return void No return value
     */
    public function setHeader(string $key, string|array $value): void
    {
        $this->headers->add($key, $value);
    }

    /**
     * Sets custom body to headers-based resonse
     *
     * @param string $body Response body emitted to the caller
     */
    public function setBody(string $body): void
    {
        $this->body = $body;
    }

    /**
     * Commits response to client.
     */
    public function run(): void
    {
        http_response_code($this->status->value);
        $this->headers->send();
        if ($this->body !== null) {
            echo $this->body;
        }
        exit;
    }
}
