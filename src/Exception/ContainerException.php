<?php

declare(strict_types=1);

namespace WpOop\Containers\Exception;

use Psr\Container\ContainerExceptionInterface;
use Exception;
use Psr\Container\ContainerInterface;
use Throwable;

/**
 * Basic implementation of container exception.
 *
 * @package WpOop\Containers
 */
class ContainerException extends Exception implements ContainerExceptionInterface
{
    /**
     * @param string $message The exception message.
     * @param int $code The exception code.
     * @param ?Throwable $previous The inner exception, if any,
     * @param ?ContainerInterface $container The container which caused the exception, if any.
     */
    public function __construct(
        string $message = "",
        int $code = 0,
        ?Throwable $previous = null,
        protected ?ContainerInterface $container = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    /**
     */
    public function getContainer(): ?ContainerInterface
    {
        return $this->container;
    }
}
