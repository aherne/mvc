<?php

namespace Lucinda\MVC\Exceptions;

/**
 * Reports invalid class metadata during framework object construction.
 *
 * Retains the original failure as the previous exception when wrapping it.
 */
final class InstantiationException extends \ReflectionException
{
}
