<?php
namespace Lucinda\MVC\Response\Transformer;

use Lucinda\MVC\Response\HttpStatus;

/**
 * Contains the blueprint of a HTTP status to send
 */
interface Status extends Transformer
{
    /**
     * Gets HTTP status to send
     *
     * @return HttpStatus HTTP response status code selected for this route or
     * response
     */
    function getHttpStatus(): HttpStatus;
}
