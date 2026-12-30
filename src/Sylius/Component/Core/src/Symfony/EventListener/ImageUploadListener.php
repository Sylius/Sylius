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

namespace Sylius\Core\Symfony\EventListener;

use Sylius\Core\Model\ImageAwareInterface;
use Sylius\Core\Uploader\ImageUploaderInterface;
use Symfony\Component\EventDispatcher\GenericEvent;
use Webmozart\Assert\Assert;

final class ImageUploadListener
{
    public function __construct(private ImageUploaderInterface $uploader)
    {
    }

    public function uploadImage(GenericEvent $event): void
    {
        $subject = $event->getSubject();
        Assert::isInstanceOf($subject, ImageAwareInterface::class);

        if (null !== $subject->getImage()) {
            $this->uploader->upload($subject->getImage());
        }
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\EventListener\ImageUploadListener::class, false)) {
    class_alias(ImageUploadListener::class, \Sylius\Bundle\CoreBundle\EventListener\ImageUploadListener::class);
}
