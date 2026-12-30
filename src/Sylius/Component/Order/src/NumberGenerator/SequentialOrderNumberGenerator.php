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

namespace Sylius\Order\NumberGenerator;

use Sylius\Order\Model\OrderInterface;
use Sylius\Order\Model\OrderSequenceInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Sylius\Resource\Factory\FactoryInterface;

final class SequentialOrderNumberGenerator implements OrderNumberGeneratorInterface
{
    /**
     * @param RepositoryInterface<OrderSequenceInterface> $sequenceRepository
     * @param FactoryInterface<OrderSequenceInterface> $sequenceFactory
     */
    public function __construct(
        private RepositoryInterface $sequenceRepository,
        private FactoryInterface $sequenceFactory,
        private int $startNumber = 1,
        private int $numberLength = 9,
    ) {
    }

    public function generate(OrderInterface $order): string
    {
        $sequence = $this->getSequence();

        $number = $this->generateNumber($sequence->getIndex());
        $sequence->incrementIndex();

        return $number;
    }

    private function generateNumber(int $index): string
    {
        $number = $this->startNumber + $index;

        return str_pad((string) $number, $this->numberLength, '0', \STR_PAD_LEFT);
    }

    private function getSequence(): OrderSequenceInterface
    {
        /** @var OrderSequenceInterface|null $sequence */
        $sequence = $this->sequenceRepository->findOneBy([]);

        if (null === $sequence) {
            $sequence = $this->sequenceFactory->createNew();
            $this->sequenceRepository->add($sequence);
        }

        return $sequence;
    }
}

if (!class_exists(\Sylius\Bundle\OrderBundle\NumberGenerator\SequentialOrderNumberGenerator::class, false)) {
    class_alias(SequentialOrderNumberGenerator::class, \Sylius\Bundle\OrderBundle\NumberGenerator\SequentialOrderNumberGenerator::class);
}
