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

namespace Tests\Sylius\Bundle\ShopBundle\Grid\Filter;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Sylius\Bundle\ShopBundle\Grid\Filter\NormalizedStringFilter;
use Sylius\Component\Grid\Data\DataSourceInterface;
use Sylius\Component\Grid\Data\ExpressionBuilderInterface;
use Sylius\Component\Grid\Filter\StringFilter;

final class NormalizedStringFilterTest extends TestCase
{
    /** @return iterable<string, array{mixed}> */
    public static function searchedTexts(): iterable
    {
        yield 'leading space' => [['type' => StringFilter::TYPE_CONTAINS, 'value' => ' comet pulse']];
        yield 'double space' => [['type' => StringFilter::TYPE_CONTAINS, 'value' => 'comet  pulse']];
        yield 'tab and trailing space' => [['type' => StringFilter::TYPE_CONTAINS, 'value' => "comet\tpulse "]];
        yield 'plain string data' => ['  comet   pulse  '];
    }

    #[Test]
    #[DataProvider('searchedTexts')]
    public function it_searches_for_the_trimmed_text_with_single_spaces(mixed $data): void
    {
        $expressionBuilder = $this->createMock(ExpressionBuilderInterface::class);
        $expressionBuilder
            ->expects($this->once())
            ->method('like')
            ->with('translation.name', '%comet pulse%')
            ->willReturn('expression')
        ;

        $dataSource = $this->createMock(DataSourceInterface::class);
        $dataSource->method('getExpressionBuilder')->willReturn($expressionBuilder);
        $dataSource->expects($this->once())->method('restrict')->with('expression');

        (new NormalizedStringFilter(new StringFilter()))
            ->apply($dataSource, 'search', $data, ['fields' => ['translation.name']])
        ;
    }

    #[Test]
    public function it_does_not_filter_when_only_whitespace_is_searched(): void
    {
        $dataSource = $this->createMock(DataSourceInterface::class);
        $dataSource->expects($this->never())->method('restrict');

        (new NormalizedStringFilter(new StringFilter()))
            ->apply($dataSource, 'search', ['type' => StringFilter::TYPE_CONTAINS, 'value' => "  \t "], ['fields' => ['translation.name']])
        ;
    }
}
