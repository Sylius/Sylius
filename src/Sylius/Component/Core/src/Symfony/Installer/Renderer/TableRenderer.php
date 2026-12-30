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

namespace Sylius\Core\Symfony\Installer\Renderer;

use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Output\OutputInterface;

final class TableRenderer
{
    private Table $table;

    /** @var array<string>|null */
    private ?array $headers = null;

    /** @var array<mixed> */
    private array $rows = [];

    private ?string $label = null;

    public function __construct(private OutputInterface $output)
    {
        $this->table = new Table($output);
    }

    /** @param array<mixed> $headers */
    public function setHeaders(array $headers): void
    {
        $this->headers = $headers;
    }

    /** @param array<mixed> $row */
    public function addRow(array $row): void
    {
        $this->rows[] = $row;
    }

    public function setLabel(string $label): void
    {
        $this->label = $label;
    }

    public function render(): void
    {
        if (null !== $this->label) {
            $this->output->writeln(sprintf('<comment>%s</comment>', $this->label));
        }

        $this->table
            ->setHeaders($this->headers)
            ->setRows($this->rows)
            ->render()
        ;
    }

    public function isEmpty(): bool
    {
        return empty($this->rows);
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Installer\Renderer\TableRenderer::class, false)) {
    class_alias(TableRenderer::class, \Sylius\Bundle\CoreBundle\Installer\Renderer\TableRenderer::class);
}
