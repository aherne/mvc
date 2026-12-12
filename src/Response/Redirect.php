<?php

namespace Lucinda\MVC\Response;

use Lucinda\MVC\Exceptions\Response\Exception;
use Lucinda\MVC\Response;

/**
 * Redirects to a new location
 */
class Redirect implements Response
{
    public const SUPPORTED_STATUSES = [301, 302, 303, 304, 307, 308];
    /**
     * Outcome or HTTP status selected for the response
     */
    private HttpStatus $status;
    /**
     * Redirect destination or resource location
     */
    private string $location;
    /**
     * Whether the redirect response disables downstream caching
     */
    private bool $preventCaching = false;

    /**
     * Sets URL to redirect to
     *
     * @param string $location Redirect destination or resource location
     * @param HttpStatus $status Outcome or HTTP status selected for the
     * response
     * @throws Exception If not supported http statuses are used
     */
    public function __construct(
        string $location,
        HttpStatus $status = HttpStatus::FOUND
    ) {
        $this->location = $location;
        $this->status = $status;
        if (!in_array($this->status->value, self::SUPPORTED_STATUSES)) {
            throw new Exception(
                "Invalid redirection status: " . $status->value
            );
        }
    }

    /**
     * Sets whether browsers should prevent caching redirection
     *
     * @param bool $flag Whether the selected option is enabled
     * @return void No return value
     */
    public function setPreventCaching(bool $flag): void
    {
        $this->preventCaching = $flag;
    }

    /**
     * Executes redirection logic
     *
     * @return void
     */
    public function run(): void
    {
        if ($this->preventCaching) {
            header("Cache-Control: no-cache, no-store, must-revalidate");
            // HTTP 1.1.
            header("Pragma: no-cache");
            header("Expires: 0");
        }
        header('Location: ' . $this->location, true, $this->status->value);
        exit();
    }
}
