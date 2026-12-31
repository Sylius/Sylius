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

namespace Tests\Sylius\Bundle\UiBundle\Twig\Component;

use PHPUnit\Framework\TestCase;
use Sylius\Bundle\UiBundle\Twig\Component\LiveCollectionTrait;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\PropertyAccess\PropertyAccess;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;

final class LiveCollectionTraitTest extends TestCase
{
    private const FORM_NAME = 'sylius_admin_product';

    private PropertyAccessorInterface $propertyAccessor;

    private object $component;

    protected function setUp(): void
    {
        $this->propertyAccessor = PropertyAccess::createPropertyAccessor();

        $this->component = new class() {
            use LiveCollectionTrait;

            protected function instantiateForm(): FormInterface
            {
                throw new \LogicException('The form is not needed in this test.');
            }
        };
        $this->component->formName = self::FORM_NAME;
    }

    public function testItAddsTheFirstItemToAnEmptyCollectionAtIndexZero(): void
    {
        $this->component->formValues = ['images' => []];

        $this->component->addCollectionItem($this->propertyAccessor, self::FORM_NAME . '[images]');

        $this->assertSame(['images' => [0 => []]], $this->component->formValues);
    }

    public function testItAddsAnItemAfterTheHighestExistingIndex(): void
    {
        $this->component->formValues = ['images' => [0 => ['type' => 'main'], 1 => ['type' => 'thumbnail']]];

        $this->component->addCollectionItem($this->propertyAccessor, self::FORM_NAME . '[images]');

        $this->assertSame([0, 1, 2], array_keys($this->component->formValues['images']));
    }

    public function testItDoesNotReuseTheIndexOfTheOnlyRemovedItem(): void
    {
        $this->component->formValues = ['images' => [0 => ['type' => 'thumbnail']]];

        $this->component->removeCollectionItem($this->propertyAccessor, self::FORM_NAME . '[images]', 0);
        $this->component->addCollectionItem($this->propertyAccessor, self::FORM_NAME . '[images]');

        $this->assertSame(['images' => [1 => []]], $this->component->formValues);
    }

    public function testItDoesNotReuseTheIndexOfTheRemovedItemWithTheHighestIndex(): void
    {
        $this->component->formValues = ['images' => [0 => ['type' => 'main'], 1 => ['type' => 'thumbnail'], 2 => ['type' => 'banner']]];

        $this->component->removeCollectionItem($this->propertyAccessor, self::FORM_NAME . '[images]', 2);
        $this->component->addCollectionItem($this->propertyAccessor, self::FORM_NAME . '[images]');

        $this->assertSame([0, 1, 3], array_keys($this->component->formValues['images']));
        $this->assertSame([], $this->component->formValues['images'][3]);
    }

    public function testItDoesNotReuseRemovedIndexesWhenAddingAnItemOfAGivenType(): void
    {
        $this->component->formValues = ['rules' => [0 => ['type' => 'item_total']]];

        $this->component->removeCollectionItem($this->propertyAccessor, self::FORM_NAME . '[rules]', 0);
        $this->component->addCollectionItem($this->propertyAccessor, self::FORM_NAME . '[rules]', 'cart_quantity');

        $this->assertSame(['rules' => [1 => ['type' => 'cart_quantity']]], $this->component->formValues);
    }

    public function testItDoesNotReuseIndexesAcrossRepeatedRemovalsAndAdditions(): void
    {
        $this->component->formValues = ['images' => [0 => ['type' => 'thumbnail']]];

        $this->component->removeCollectionItem($this->propertyAccessor, self::FORM_NAME . '[images]', 0);
        $this->component->addCollectionItem($this->propertyAccessor, self::FORM_NAME . '[images]');
        $this->component->removeCollectionItem($this->propertyAccessor, self::FORM_NAME . '[images]', 1);
        $this->component->addCollectionItem($this->propertyAccessor, self::FORM_NAME . '[images]');

        $this->assertSame(['images' => [2 => []]], $this->component->formValues);
    }

    public function testItTracksRemovedIndexesSeparatelyForEachCollection(): void
    {
        $this->component->formValues = [
            'images' => [0 => ['type' => 'thumbnail']],
            'translations' => [],
        ];

        $this->component->removeCollectionItem($this->propertyAccessor, self::FORM_NAME . '[images]', 0);
        $this->component->addCollectionItem($this->propertyAccessor, self::FORM_NAME . '[translations]');

        $this->assertSame(['images' => [], 'translations' => [0 => []]], $this->component->formValues);
        $this->assertSame(['[images]' => [0]], $this->component->liveCollectionRemovedKeys);
    }

    public function testItTracksRemovedIndexesRegardlessOfWhetherTheFieldNameContainsTheFormName(): void
    {
        $this->component->formValues = ['images' => [0 => ['type' => 'thumbnail']]];

        $this->component->removeCollectionItem($this->propertyAccessor, 'images', 0);
        $this->component->addCollectionItem($this->propertyAccessor, self::FORM_NAME . '[images]');

        $this->assertSame(['images' => [1 => []]], $this->component->formValues);
    }

    public function testItDoesNotTrackAnIndexThatDoesNotExistInTheCollection(): void
    {
        $this->component->formValues = ['images' => [0 => ['type' => 'thumbnail']]];

        $this->component->removeCollectionItem($this->propertyAccessor, self::FORM_NAME . '[images]', 5);

        $this->assertSame(['images' => [0 => ['type' => 'thumbnail']]], $this->component->formValues);
        $this->assertSame([], $this->component->liveCollectionRemovedKeys);
    }

    public function testItDoesNotReuseTheRemovedIndexInACollectionWithNonNumericKeys(): void
    {
        $this->component->formValues = ['values' => ['red' => [], 0 => [], 1 => []]];

        $this->component->removeCollectionItem($this->propertyAccessor, self::FORM_NAME . '[values]', 1);
        $this->component->addCollectionItem($this->propertyAccessor, self::FORM_NAME . '[values]');

        $this->assertSame(['red', 0, 2], array_keys($this->component->formValues['values']));
    }
}
