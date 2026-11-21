<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class TableSuppliers extends AbstractMigration
{
    /**
     * Change Method.
     *
     * Write your reversible migrations using this method.
     *
     * More information on writing migrations is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method
     *
     * Remember to call "create()" or "update()" and NOT "save()" when working
     * with the Table class.
     */
    public function change(): void
    {
        $table = $this->table('suppliers');
        $table->addColumn('company_name', 'string', ['limit' => 255])
            ->addColumn('contact_email', 'string', ['limit' => 255])
            ->addColumn('phone', 'string', ['limit' => 20])
            ->addTimestampsWithTimezone()
            ->addColumn('deleted_at', 'timestamp', ['timezone' => true])
            ->addIndex(['company_name'])
            ->create();
    }
}
