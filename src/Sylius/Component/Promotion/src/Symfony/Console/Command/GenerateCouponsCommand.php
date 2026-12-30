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

namespace Sylius\Promotion\Symfony\Console\Command;

use Sylius\Promotion\Generator\PromotionCouponGeneratorInstruction;
use Sylius\Promotion\Generator\PromotionCouponGeneratorInterface;
use Sylius\Promotion\Generator\ReadablePromotionCouponGeneratorInstructionInterface;
use Sylius\Promotion\Model\PromotionInterface;
use Sylius\Promotion\Repository\PromotionRepositoryInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'sylius:promotion:generate-coupons',
    description: 'Generates coupons for a given promotion',
)]
final class GenerateCouponsCommand extends Command
{
    /** @param PromotionRepositoryInterface<PromotionInterface> $promotionRepository */
    public function __construct(
        private PromotionRepositoryInterface $promotionRepository,
        private PromotionCouponGeneratorInterface $couponGenerator,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('promotion-code', InputArgument::REQUIRED, 'Code of the promotion')
            ->addArgument('count', InputArgument::REQUIRED, 'Amount of coupons to generate')
            ->addOption('length', 'len', InputOption::VALUE_OPTIONAL, 'Length of the coupon code (default 10)', '10')
        ;
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        /** @var string $promotionCode */
        $promotionCode = $input->getArgument('promotion-code');

        /** @var PromotionInterface|null $promotion */
        $promotion = $this->promotionRepository->findOneBy(['code' => $promotionCode]);

        if ($promotion === null) {
            $output->writeln('<error>No promotion found with this code</error>');

            return 1;
        }

        if (!$promotion->isCouponBased()) {
            $output->writeln('<error>This promotion is not coupon based</error>');

            return 1;
        }

        $instruction = $this->getGeneratorInstructions(
            (int) $input->getArgument('count'),
            (int) $input->getOption('length'),
        );

        try {
            $this->couponGenerator->generate($promotion, $instruction);
        } catch (\Exception $exception) {
            $output->writeln('<error>' . $exception->getMessage() . '</error>');

            return 1;
        }

        $output->writeln('<info>Coupons have been generated</info>');

        return 0;
    }

    public function getGeneratorInstructions(int $count, int $codeLength): ReadablePromotionCouponGeneratorInstructionInterface
    {
        return new PromotionCouponGeneratorInstruction(
            amount: $count,
            codeLength: $codeLength,
        );
    }
}

if (!class_exists(\Sylius\Bundle\PromotionBundle\Console\Command\GenerateCouponsCommand::class, false)) {
    class_alias(GenerateCouponsCommand::class, \Sylius\Bundle\PromotionBundle\Console\Command\GenerateCouponsCommand::class);
}
