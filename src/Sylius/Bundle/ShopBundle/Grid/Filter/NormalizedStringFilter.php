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

namespace Sylius\Bundle\ShopBundle\Grid\Filter;

use Sylius\Component\Grid\Data\DataSourceInterface;
use Sylius\Component\Grid\Filtering\FilterInterface;

/**
 * Trims the searched text and collapses runs of whitespace before the decorated filter uses it,
 * so a pasted " comet  pulse" finds the same products as "comet pulse".
 */
final class NormalizedStringFilter implements FilterInterface
{
    public function __construct(private readonly FilterInterface $decoratedFilter)
    {
    }

    public function apply(DataSourceInterface $dataSource, string $name, $data, array $options): void
    {
        $this->decoratedFilter->apply($dataSource, $name, $this->normalize($data), $options);
    }

    private function normalize(mixed $data): mixed
    {
        if (is_string($data)) {
            return $this->normalizeValue($data);
        }

        if (is_array($data) && is_string($data['value'] ?? null)) {
            $data['value'] = $this->normalizeValue($data['value']);
        }

        return $data;
    }

    private function normalizeValue(string $value): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $value));
    }
}
