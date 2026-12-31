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

namespace Tests\Sylius\Bundle\ProductBundle\Form\EventSubscriber;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Sylius\Bundle\ProductBundle\Form\EventSubscriber\ConfigurableProductSubscriber;
use Sylius\Component\Product\Model\ProductInterface;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Validator\Constraints\IsFalse;
use Webmozart\Assert\InvalidArgumentException;

#[CoversClass(ConfigurableProductSubscriber::class)]
final class ConfigurableProductSubscriberTest extends TestCase
{
    private ConfigurableProductSubscriber $subscriber;

    protected function setUp(): void
    {
        $this->subscriber = new ConfigurableProductSubscriber();
    }

    public function testSubscribesToEvents(): void
    {
        $this->assertSame(
            [
                FormEvents::PRE_SET_DATA => 'preSetData',
            ],
            ConfigurableProductSubscriber::getSubscribedEvents(),
        );
    }

    public function testDisablesProductAndAddsIsFalseConstraintForConfigurableProductWithoutVariants(): void
    {
        $product = $this->createProduct(configurable: true, hasVariants: false);
        $product->expects($this->once())->method('setEnabled')->with(false);

        /** @var FormInterface&MockObject $form */
        $form = $this->createMock(FormInterface::class);
        $form
            ->expects($this->once())
            ->method('add')
            ->with('enabled', CheckboxType::class, $this->callback(static function (array $options): bool {
                if (!isset($options['constraints']) || 1 !== count($options['constraints'])) {
                    return false;
                }

                $constraint = $options['constraints'][0];

                return
                    $constraint instanceof IsFalse &&
                    'sylius.product.enabled.configurable_without_variants' === $constraint->message &&
                    ['sylius'] === $constraint->groups
                ;
            }))
        ;

        $this->subscriber->preSetData(new FormEvent($form, $product));
    }

    public function testDoesNothingOnPreSetDataForConfigurableProductWithVariants(): void
    {
        $product = $this->createProduct(configurable: true, hasVariants: true);
        $product->expects($this->never())->method('setEnabled');

        /** @var FormInterface&MockObject $form */
        $form = $this->createMock(FormInterface::class);
        $form->expects($this->never())->method('add');

        $this->subscriber->preSetData(new FormEvent($form, $product));
    }

    public function testDoesNothingOnPreSetDataForSimpleProduct(): void
    {
        $product = $this->createProduct(configurable: false, hasVariants: true);
        $product->expects($this->never())->method('setEnabled');

        /** @var FormInterface&MockObject $form */
        $form = $this->createMock(FormInterface::class);
        $form->expects($this->never())->method('add');

        $this->subscriber->preSetData(new FormEvent($form, $product));
    }

    public function testThrowsExceptionWhenDataIsNotAProduct(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->subscriber->preSetData(new FormEvent($this->createStub(FormInterface::class), null));
    }

    private function createProduct(bool $configurable, bool $hasVariants): MockObject&ProductInterface
    {
        $product = $this->createMock(ProductInterface::class);
        $product->method('isConfigurable')->willReturn($configurable);
        $product->method('hasVariants')->willReturn($hasVariants);

        return $product;
    }
}
