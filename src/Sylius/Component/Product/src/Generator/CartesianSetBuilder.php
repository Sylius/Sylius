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

namespace Sylius\Product\Generator;

use Webmozart\Assert\Assert;

/**
 * Builds the Cartesian product set from one or more given sets.
 */
final class CartesianSetBuilder
{
    /**
     * @param array<array-key, mixed> $setTuples
     *
     * @return array<array-key, mixed>
     *
     * @throws \InvalidArgumentException If the array is empty.
     * @throws \InvalidArgumentException If the array does not contain arrays of set tuples.
     */
    public function build(array $setTuples)
    {
        return $this->doBuild($setTuples, false);
    }

    /**
     * @param array<array-key, mixed> $setTuples
     *
     * @return array<array-key, mixed>
     */
    private function doBuild(array $setTuples, bool $isRecursiveStep): array
    {
        $countTuples = count($setTuples);

        if (1 === $countTuples) {
            return reset($setTuples);
        }

        $setTuples = $this->validateTuples($setTuples, $countTuples);

        $keys = array_keys($setTuples);
        $a = array_shift($setTuples);
        $k = array_shift($keys);

        $b = $this->doBuild($setTuples, true);

        $result = [];

        foreach ($a as $valueA) {
            if (!$valueA) {
                continue;
            }

            foreach ($b as $valueB) {
                $result[] = $this->getResult($isRecursiveStep, $k, $keys, $valueA, $valueB);
            }
        }

        return $result;
    }

    /**
     * @param array<array-key, mixed> $setTuples
     *
     * @return array<array-key, mixed>
     *
     * @throws \InvalidArgumentException
     */
    private function validateTuples(array $setTuples, int $countTuples): array
    {
        Assert::notEq(0, $countTuples, 'The set builder requires a single array of one or more array sets.');

        foreach ($setTuples as $tuple) {
            Assert::isArray($tuple, 'The set builder requires a single array of one or more array sets.');
        }

        return $setTuples;
    }

    /**
     * @param array<array-key, mixed> $keys
     *
     * @return array<array-key, mixed>
     */
    private function getResult(bool $isRecursiveStep, mixed $k, array $keys, mixed $valueA, mixed $valueB): array
    {
        if ($isRecursiveStep) {
            return array_merge([$valueA], (array) $valueB);
        }

        return [$k => $valueA] + array_combine($keys, (array) $valueB);
    }
}

if (!class_exists(\Sylius\Component\Product\Generator\CartesianSetBuilder::class, false)) {
    class_alias(CartesianSetBuilder::class, \Sylius\Component\Product\Generator\CartesianSetBuilder::class);
}
