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

namespace Sylius\Core\Symfony\Installer\Checker;

use Sylius\Core\Installer\Requirement\Requirement;
use Sylius\Core\Installer\Requirement\RequirementCollection;
use Sylius\Core\Installer\Requirement\SyliusRequirements;
use Sylius\Core\Symfony\Installer\Renderer\TableRenderer;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

final class SyliusRequirementsChecker implements RequirementsCheckerInterface
{
    private bool $fulfilled = true;

    public function __construct(private SyliusRequirements $syliusRequirements)
    {
    }

    public function check(InputInterface $input, OutputInterface $output): bool
    {
        $helpTable = new TableRenderer($output);
        $helpTable->setHeaders(['Issue', 'Recommendation']);

        foreach ($this->syliusRequirements as $collection) {
            $notFulfilledTable = new TableRenderer($output);
            $notFulfilledTable->setHeaders(['Requirement', 'Status']);
            $this->checkRequirementsInCollection($collection, $notFulfilledTable, $helpTable, $input->getOption('verbose'));
        }

        if (!$helpTable->isEmpty()) {
            $helpTable->render();
        }

        return $this->fulfilled;
    }

    private function checkRequirementsInCollection(
        RequirementCollection $collection,
        TableRenderer $notFulfilledTable,
        TableRenderer $helpTable,
        mixed $verbose,
    ): void {
        /** @var Requirement $requirement */
        foreach ($collection as $requirement) {
            $label = $requirement->getLabel();

            if ($requirement->isFulfilled()) {
                $notFulfilledTable->addRow([$label, '<info>OK!</info>']);

                continue;
            }

            $notFulfilledTable->addRow([$label, $this->getRequirementRequiredMessage($requirement)]);
            $helpTable->addRow([$label, sprintf('<comment>%s</comment>', $requirement->getHelp())]);
        }

        if ($verbose || !$this->fulfilled) {
            $notFulfilledTable->setLabel($collection->getLabel());
            $notFulfilledTable->render();
        }
    }

    private function getRequirementRequiredMessage(Requirement $requirement): string
    {
        if ($requirement->isRequired()) {
            $this->fulfilled = false;

            return '<error>ERROR!</error>';
        }

        return '<comment>WARNING!</comment>';
    }
}

if (!class_exists(\Sylius\Bundle\CoreBundle\Installer\Checker\SyliusRequirementsChecker::class, false)) {
    class_alias(SyliusRequirementsChecker::class, \Sylius\Bundle\CoreBundle\Installer\Checker\SyliusRequirementsChecker::class);
}
