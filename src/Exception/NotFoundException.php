<?php

declare(strict_types=1);

namespace WpOop\Containers\Exception;

use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use Throwable;

/**
 * Basic implementation of container exception.
 *
 * @package WpOop\Containers
 */
class NotFoundException extends ContainerException implements NotFoundExceptionInterface
{
    /**
     * @param string $dataKey The key that is not found.
     * @param string $message The exception message.
     * @param int $code The exception code.
     * @param ?Throwable $previous The inner exception, if any,
     * @param ?ContainerInterface $container The container that caused the exception, if any,
     */
    public function __construct(
        protected string $dataKey,
        string $message = "",
        int $code = 0,
        ?Throwable $previous = null,
        ?ContainerInterface $container = null
    ) {
        parent::__construct($message, $code, $previous, $container);
    }

    /**
     * Retrieves the key that was not found.
     *
     * @return string The key.
     */
    public function getDataKey(): string
    {
        return $this->dataKey;
    }
}
