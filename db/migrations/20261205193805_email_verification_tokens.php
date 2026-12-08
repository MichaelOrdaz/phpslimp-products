<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class EmailVerificationTokens extends AbstractMigration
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
        $table = $this->table('email_verification_tokens');
        $table->addColumn('user_id', 'integer', ['signed' => false, 'null' => true])
        ->addColumn('token', 'string', ['limit' => 255])
        ->addColumn('expired_at', 'timestamp')
        ->addColumn('used_at', 'timestamp')
        ->addTimestampsWithTimezone()
        ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE'])
        ->create();
    }
}
