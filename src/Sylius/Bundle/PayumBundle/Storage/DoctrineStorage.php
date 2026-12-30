<?php

/*
 * This file is part of the Sylius package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Sylius\Bundle\PayumBundle\Storage;

use Payum\Core\Bridge\Doctrine\Storage\DoctrineStorage as BaseDoctrineStorage;
use Payum\Core\Model\Identity;
use Payum\Core\Storage\IdentityInterface;
use Sylius\Bundle\PayumBundle\Model\GatewayConfigInterface;

class DoctrineStorage extends BaseDoctrineStorage
{
    /** @param mixed $id */
    public function find($id): ?object
    {
        // The tokens store the name of the class, which may be a former one
        if ($id instanceof IdentityInterface && class_exists($id->getClass())) {
            $id = new Identity($id->getId(), (new \ReflectionClass($id->getClass()))->getName());
        }

        /** @var object|null $resource */
        $resource = parent::find($id);

        return $resource;
    }

    protected function doFind($id): ?object
    {
        /** @var object|null $resource */
        $resource = parent::doFind($id);

        if (null === $resource) {
            return null;
        }

        if (!$resource instanceof GatewayConfigInterface) {
            return $resource;
        }

        return $resource->getUsePayum() ? $resource : null;
    }

    /** @param array<mixed> $criteria */
    public function findBy(array $criteria): array
    {
        /** @var array<object> $resources */
        $resources = parent::findBy($criteria);

        return array_filter($resources, static function ($resource) {
            if (!$resource instanceof GatewayConfigInterface) {
                return true;
            }

            return $resource->getUsePayum();
        });
    }
}
