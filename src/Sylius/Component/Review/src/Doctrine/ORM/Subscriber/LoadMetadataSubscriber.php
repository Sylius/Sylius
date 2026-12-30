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

namespace Sylius\Review\Doctrine\ORM\Subscriber;

use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Event\LoadClassMetadataEventArgs;
use Doctrine\ORM\Mapping\ClassMetadata;

final class LoadMetadataSubscriber implements EventSubscriber
{
    /** @param array<string, mixed> $subjects */
    public function __construct(private array $subjects)
    {
    }

    public function getSubscribedEvents(): array
    {
        return [
            'loadClassMetadata',
        ];
    }

    public function loadClassMetadata(LoadClassMetadataEventArgs $eventArguments): void
    {
        $metadata = $eventArguments->getClassMetadata();

        $metadataFactory = $eventArguments->getEntityManager()->getMetadataFactory();

        foreach ($this->subjects as $subject => $class) {
            if ($class['review']['classes']['model'] === $metadata->getName()) {
                if (!$metadata->hasAssociation('reviewSubject')) {
                    $reviewableEntity = $class['subject'];
                    $reviewableEntityMetadata = $metadataFactory->getMetadataFor($reviewableEntity);

                    $metadata->mapManyToOne($this->createSubjectMapping($reviewableEntity, $subject, $reviewableEntityMetadata));
                }

                if (!$metadata->hasAssociation('author')) {
                    $reviewerEntity = $class['reviewer']['classes']['model'];
                    $reviewerEntityMetadata = $metadataFactory->getMetadataFor($reviewerEntity);

                    $metadata->mapManyToOne($this->createReviewerMapping($reviewerEntity, $reviewerEntityMetadata));
                }
            }

            if ($class['subject'] === $metadata->getName() && !$metadata->hasAssociation('reviews')) {
                $reviewEntity = $class['review']['classes']['model'];

                $metadata->mapOneToMany($this->createReviewsMapping($reviewEntity));
            }
        }
    }

    /** @return array<string, array<array-key, array<string, mixed>>|string> */
    private function createSubjectMapping(
        string $reviewableEntity,
        string $subject,
        ClassMetadata $reviewableEntityMetadata,
    ): array {
        return [
            'fieldName' => 'reviewSubject',
            'targetEntity' => $reviewableEntity,
            'inversedBy' => 'reviews',
            'joinColumns' => [[
                'name' => $subject . '_id',
                'referencedColumnName' => $reviewableEntityMetadata->fieldMappings['id']['columnName'] ?? $reviewableEntityMetadata->fieldMappings['id']['fieldName'],
                'nullable' => false,
                'onDelete' => 'CASCADE',
            ]],
        ];
    }

    /** @return array<string, array<array-key, array<string, mixed>>|string[]|string> */
    private function createReviewerMapping(string $reviewerEntity, ClassMetadata $reviewerEntityMetadata): array
    {
        return [
            'fieldName' => 'author',
            'targetEntity' => $reviewerEntity,
            'joinColumns' => [[
                'name' => 'author_id',
                'referencedColumnName' => $reviewerEntityMetadata->fieldMappings['id']['columnName'] ?? $reviewerEntityMetadata->fieldMappings['id']['fieldName'],
                'nullable' => false,
                'onDelete' => 'CASCADE',
            ]],
            'cascade' => ['persist'],
        ];
    }

    /** @return array<string, string[]|string> */
    private function createReviewsMapping(string $reviewEntity): array
    {
        return [
            'fieldName' => 'reviews',
            'targetEntity' => $reviewEntity,
            'mappedBy' => 'reviewSubject',
            'cascade' => ['all'],
        ];
    }
}

if (!class_exists(\Sylius\Bundle\ReviewBundle\Doctrine\ORM\Subscriber\LoadMetadataSubscriber::class, false)) {
    class_alias(LoadMetadataSubscriber::class, \Sylius\Bundle\ReviewBundle\Doctrine\ORM\Subscriber\LoadMetadataSubscriber::class);
}
