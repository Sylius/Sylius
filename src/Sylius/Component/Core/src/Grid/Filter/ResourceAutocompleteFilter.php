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

namespace Sylius\Core\Grid\Filter;

use Sylius\Component\Grid\Data\DataSourceInterface;
use Sylius\Component\Grid\Filtering\FilterInterface;
use Webmozart\Assert\Assert;

/** @experimental */
final class ResourceAutocompleteFilter implements FilterInterface
{
    /** @param array<string, mixed> $options */
    public function apply(DataSourceInterface $dataSource, string $name, $data, array $options): void
    {
        if (empty($data)) {
            return;
        }

        $expressionBuilder = $dataSource->getExpressionBuilder();
        $fields = $options['fields'] ?? [$name];

        Assert::string($data);
        $values = explode(',', $data);

        $expressions = [];
        foreach ($fields as $field) {
            foreach ($values as $value) {
                $expressions[] = $expressionBuilder->equals($field, $value);
            }
        }

        $dataSource->restrict($expressionBuilder->orX(...$expressions));
    }
}

if (!class_exists(\Sylius\Component\Core\Grid\Filter\ResourceAutocompleteFilter::class, false)) {
    class_alias(ResourceAutocompleteFilter::class, \Sylius\Component\Core\Grid\Filter\ResourceAutocompleteFilter::class);
}
