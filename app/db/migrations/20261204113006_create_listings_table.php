<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateListingsTable extends AbstractMigration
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
    $table = $this->table('listings');
    $table->addColumn('user_id', 'integer', ['signed' => false])
          ->addColumn('category_id', 'integer', ['signed' => false])
          ->addColumn('title', 'string', ['limit' => 150])
          ->addColumn('description', 'text')
          ->addColumn('price', 'decimal', ['precision' => 8, 'scale' => 2, 'null' => true])
          ->addColumn('listing_type', 'enum', ['values' => ['sell', 'exchange', 'free'], 'default' => 'sell'])
          ->addColumn('item_condition', 'enum', ['values' => ['new', 'like_new', 'good', 'fair']])
          ->addColumn('status', 'enum', ['values' => ['available', 'reserved', 'sold'], 'default' => 'available'])
          ->addTimestamps()
          ->addIndex(['status'])
          ->addIndex(['price'])
          ->addForeignKey('user_id', 'users', 'id', ['delete' => 'CASCADE'])
          ->addForeignKey('category_id', 'categories', 'id', ['delete' => 'RESTRICT'])
          ->create();
    }
}
