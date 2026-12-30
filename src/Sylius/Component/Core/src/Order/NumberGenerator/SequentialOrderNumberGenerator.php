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

namespace Sylius\Core\Order\NumberGenerator;

use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Sylius\Bundle\OrderBundle\NumberGenerator\OrderNumberGeneratorInterface;
use Sylius\Component\Order\Model\OrderInterface;
use Sylius\Core\Model\OrderSequenceInterface;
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
        private EntityManagerInterface $sequenceManager,
        private int $startNumber = 1,
        private int $numberLength = 9,
    ) {
    }

    public function generate(OrderInterface $order): string
    {
        $sequence = $this->getSequence();

        if ($this->sequenceManager->getConnection()->isTransactionActive()) {
            $this->lockForUpdate($sequence);
        } else {
            $this->sequenceManager->lock($sequence, LockMode::OPTIMISTIC, $sequence->getVersion());
        }

        $number = $this->generateNumber($sequence->getIndex());
        $sequence->incrementIndex();

        return $number;
    }

    /**
     * Waits for concurrent transactions holding the row, then reloads the committed index.
     * Skipped when the sequence is new or its index was already incremented in this unit of work:
     * the in-memory value is then ahead of the database.
     */
    private function lockForUpdate(OrderSequenceInterface $sequence): void
    {
        $originalData = $this->sequenceManager->getUnitOfWork()->getOriginalEntityData($sequence);
        if (($originalData['index'] ?? null) !== $sequence->getIndex()) {
            return;
        }

        $this->sequenceManager->refresh($sequence, LockMode::PESSIMISTIC_WRITE);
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

        if (null !== $sequence) {
            return $sequence;
        }

        /** @var OrderSequenceInterface $sequence */
        $sequence = $this->sequenceFactory->createNew();
        $this->sequenceManager->persist($sequence);

        return $sequence;
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Order\NumberGenerator\SequentialOrderNumberGenerator::class, false)) {
    class_alias(SequentialOrderNumberGenerator::class, \Sylius\Bundle\CoreBundle\Order\NumberGenerator\SequentialOrderNumberGenerator::class);
}
