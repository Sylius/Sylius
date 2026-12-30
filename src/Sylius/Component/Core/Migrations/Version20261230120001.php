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

namespace Sylius\Bundle\CoreBundle\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Sylius\Core\Doctrine\Migrations\AbstractPostgreSQLMigration;

final class Version20261230120001 extends AbstractPostgreSQLMigration
{
    public function getDescription(): string
    {
        return 'Use the new name of the address class in the address log entries (PostgreSQL).';
    }

    public function up(Schema $schema): void
    {
        $this->renameAddressClass('Sylius\Component\Core\Model\Address', 'Sylius\Core\Model\Address');
    }

    public function down(Schema $schema): void
    {
        $this->renameAddressClass('Sylius\Core\Model\Address', 'Sylius\Component\Core\Model\Address');
    }

    private function renameAddressClass(string $from, string $to): void
    {
        $this->addSql('UPDATE sylius_address_log_entries SET object_class = :to WHERE object_class = :from', ['from' => $from, 'to' => $to]);
    }
}
