<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class TableSProducts extends AbstractMigration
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
        $table = $this->table('products');
        $table->addColumn('name', 'string', ['limit' => 100])
            ->addColumn('description', 'text')
            ->addColumn('sku', 'string', ['limit' => 100])
            ->addColumn('price', 'decimal', ['precision' => 10, 'scale' => 2])
            ->addColumn('file_url', 'string', ['limit' => 255])
            ->addColumn('category_id', 'integer', ['signed' => false, 'null' => true])
            ->addColumn('supplier_id', 'integer', ['signed' => false, 'null' => true])
            ->addTimestampsWithTimezone()
            ->addColumn('deleted_at', 'timestamp', ['timezone' => true])
            ->addIndex(['name'], ['unique' => true])
            ->addForeignKey('category_id', 'categories', 'id', ['delete' => 'SET_NULL'])
            ->addForeignKey('supplier_id', 'suppliers', 'id', ['delete' => 'SET_NULL'])
            ->create();
    }
}
