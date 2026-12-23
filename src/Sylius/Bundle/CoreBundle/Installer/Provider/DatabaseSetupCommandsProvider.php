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

namespace Sylius\Bundle\CoreBundle\Installer\Provider;

use Doctrine\DBAL\Exception;
use Doctrine\DBAL\Platforms\MySQLPlatform;
use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\DBAL\Schema\AbstractSchemaManager;
use Doctrine\ORM\EntityManagerInterface;
use Sylius\Bundle\CoreBundle\Doctrine\Platform\PlatformHelper;
use Symfony\Component\Console\Helper\QuestionHelper;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ConfirmationQuestion;
use Symfony\Component\Console\Style\SymfonyStyle;

final class DatabaseSetupCommandsProvider implements DatabaseSetupCommandsProviderInterface
{
    /** @var AbstractSchemaManager<PostgreSQLPlatform|MySQLPlatform>|null */
    private ?AbstractSchemaManager $schemaManager = null;

    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    public function getCommands(InputInterface $input, OutputInterface $output, QuestionHelper $questionHelper): array
    {
        $outputStyle = new SymfonyStyle($input, $output);

        if ($this->isSQLite()) {
            $outputStyle->warning('Sylius does not officially support SQLite.');
            $outputStyle->caution('This action will erase your database.');

            $question = new ConfirmationQuestion('Do you want to drop all of them?', false);
            if ($questionHelper->ask($input, $output, $question)) {
                return [
                    'doctrine:schema:drop' => ['--force' => true],
                    'doctrine:schema:update' => ['--force' => true],
                ];
            }

            return [];
        }

        if ($this->isSchemaHasAnyTable()) {
            $outputStyle->text(sprintf('The database <info>%s</info> exists and it contains some tables.', $this->getDatabaseName()));
            $outputStyle->caution('This action will erase your database.');

            $question = new ConfirmationQuestion('Do you want to drop all of them?', false);
            if ($questionHelper->ask($input, $output, $question)) {
                return [
                    'doctrine:schema:drop' => ['--force' => true],
                    'doctrine:migrations:version' => ['--delete' => true, '--all' => true, '--no-interaction' => true],
                    'doctrine:migrations:migrate' => ['--no-interaction' => true],
                ];
            }

            return [];
        }

        if ($this->isEmptyDatabasePresent()) {
            $outputStyle->text(
                sprintf('The database <info>%s</info> already exists and it has no tables.', $this->getDatabaseName()),
            );

            return ['doctrine:migrations:migrate' => ['--no-interaction' => true]];
        }

        return [
            'doctrine:database:create' => [],
            'doctrine:migrations:migrate' => ['--no-interaction' => true],
        ];
    }

    private function isEmptyDatabasePresent(): bool
    {
        try {
            return 0 === count($this->createSchemaManager()->listTableNames());
        } catch (\Exception) {
            return false;
        }
    }

    private function isSchemaHasAnyTable(): bool
    {
        try {
            return 0 !== count($this->createSchemaManager()->listTableNames());
        } catch (\Exception) {
            return false;
        }
    }

    private function getDatabaseName(): string
    {
        return $this->entityManager->getConnection()->getDatabase();
    }

    /**
     * @return AbstractSchemaManager<PostgreSQLPlatform|MySQLPlatform>
     *
     * @throws Exception
     */
    private function createSchemaManager(): AbstractSchemaManager
    {
        if (null === $this->schemaManager) {
            $this->schemaManager = $this->entityManager->getConnection()->createSchemaManager();
        }

        return $this->schemaManager;
    }

    private function isSQLite(): bool
    {
        return PlatformHelper::isSqlite($this->entityManager->getConnection()->getDatabasePlatform());
    }
}
