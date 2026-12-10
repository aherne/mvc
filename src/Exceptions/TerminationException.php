<?php

namespace Lucinda\MVC\Exceptions;

use Lucinda\MVC\Response;

use Lucinda\MVC\Response\Basic;

/**
 * Terminates execution with a response
 */
final class TerminationException extends \RuntimeException
{
    /**
     * Response carried to the front controller for immediate emission
     */
    private Response $response;

    /**
     * Sets response to terminate execution with
     *
     * @param Response $response Response whose status, headers or body are
     * being inspected or changed
     * @throws ConfigurationException If required settings or dependencies are
     * missing or invalid
     */
    public function __construct(Response $response) {
        if ($response instanceof Basic) {
            throw new ConfigurationException("Basic responses should not be terminated abruptly!");
        }
        $this->response = $response;
    }

    /**
     * Gets response to terminate with
     *
     * @return Response Response carried to the front controller for immediate
     * emission
     */
    public function getResponse(): Response
    {
        return $this->response;
    }
}