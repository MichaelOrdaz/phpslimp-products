<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class FirstUser extends AbstractMigration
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
    public function up(): void
    {
        $table = $this->table('users');
        $table->insert([
            'name' => 'Admin',
            'paternal_surname' => 'Admin',
            'maternal_surname' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => password_hash('$3cr3t_w0rd', PASSWORD_DEFAULT),
            'role' => 'admin',
        ])->saveData();
    }
}
