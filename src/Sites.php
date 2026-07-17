<?php

declare(strict_types=1);

namespace WpOop\Containers;

use Dhii\Collection\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use WP_Site;
use WpOop\Containers\Exception\NotFoundException;
use WpOop\Containers\Util\StringTranslatingTrait;

/**
 * Allows retrieval of WP site objects by ID.
 *
 * @package WpOop\Containers
 */
class Sites implements ContainerInterface
{
    use StringTranslatingTrait;

    /**
     * @inheritDoc
     *
     * @param string $id Identifier of the entry to look for.
     *
     * @return WP_Site The site for the specified ID.
     */
    #[\Override]
    public function get(string $id): mixed
    {
        $id = intval($id);
        $site = get_site($id);

        if (!$site) {
            throw new NotFoundException(
                (string) $id,
                $this->__('No site found for ID "%1$d"', [$id]),
                0,
                null,
                $this
            );
        }

        return $site;
    }

    /**
     * @inheritDoc
     *
     * @param string $id Identifier of the entry to look for.
     */
    #[\Override]
    public function has(string $id): bool
    {
        /** @psalm-suppress InvalidCatch */
        try {
            $this->get($id);
        } catch (NotFoundExceptionInterface) {
            return false;
        }

        return true;
    }
}
