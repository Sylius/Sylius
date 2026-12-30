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

namespace Tests\Sylius\Bundle\PayumBundle\Storage;

use Doctrine\Persistence\ObjectManager;
use Payum\Core\Model\Identity;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Bundle\PayumBundle\Storage\DoctrineStorage;
use Sylius\Core\Model\Order;
use Sylius\Core\Model\Payment;

#[CoversClass(DoctrineStorage::class)]
final class DoctrineStorageTest extends TestCase
{
    #[Test]
    public function it_finds_a_model_whose_identity_has_the_former_class_name(): void
    {
        $payment = new Payment();

        self::assertSame($payment, $this->createStorage($payment)->find(new Identity(42, 'Sylius\Component\Core\Model\Payment')));
        self::assertSame($payment, $this->createStorage($payment)->find(new Identity(42, Payment::class)));
    }

    #[Test]
    public function it_does_not_find_the_model_of_another_storage(): void
    {
        self::assertNull($this->createStorage(new Payment())->find(new Identity(42, Order::class)));
    }

    private function createStorage(Payment $payment): DoctrineStorage
    {
        $objectManager = $this->createStub(ObjectManager::class);
        $objectManager->method('find')->willReturn($payment);

        return new DoctrineStorage($objectManager, Payment::class);
    }
}
