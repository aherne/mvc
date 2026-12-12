<?php

namespace Lucinda\MVC\Response;

use Lucinda\MVC\Exceptions\Response\Exception;
use Lucinda\MVC\Response\Attachment\Partial;
use Lucinda\MVC\Response\Transformer\Status as HttpStatusTransformer;
use Lucinda\MVC\Response\Transformer\Headers as HttpHeadersTransformer;

/**
 * Compiles information about an a basic http response
 */
final class Http extends Basic
{
    /**
     * Outcome or HTTP status selected for the response
     */
    private ?HttpStatus $status = null;
    /**
     * Header values indexed by name
     */
    private Headers $headers;

    /**
     * Prepares response headers
     */
    public function __construct()
    {
        $this->headers = new Headers();
    }

    /**
     * Sets HTTP response status by its numeric code.
     *
     * @param HttpStatus $status Outcome or HTTP status selected for the
     * response
     * @throws Exception If set status cannot complete with the supplied
     * dependencies
     */
    public function setStatus(HttpStatus $status): void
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
     * Commits response to client.
     *
     * @throws Exception If run cannot complete with the supplied dependencies
     */
    public function run(): void
    {
        // sends headers
        if (headers_sent()) {
            throw new Exception("Headers were sent already!");
        }

        if ($this->status !== null) {
            http_response_code($this->status->value);
        }

        $this->headers->send();

        // displays body
        parent::run();
    }

    /**
     * Sends response body back to caller
     *
     * @param string $body Response body emitted to the caller
     */
    protected function emit(string $body): void
    {
        echo $body;
    }
}
