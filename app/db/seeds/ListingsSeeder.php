<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class ListingsSeeder extends AbstractSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeders is available here:
     * https://book.cakephp.org/phinx/0/en/seeding.html
     */

    public function getDependencies(): array
    {
        return ['UsersSeeder', 'CategoriesSeeder'];
    }

    public function run(): void
    {
        $data = [
            [
                'user_id'        => 2,
                'category_id'    => 1,
                'title'          => 'IKEA desk chair',
                'description'    => 'Black office chair, height adjustable. Pick up near campus.',
                'price'          => 15.00,
                'listing_type'   => 'sell',
                'item_condition' => 'good',
            ],
            [
                'user_id'        => 2,
                'category_id'    => 3,
                'title'          => 'Kettle',
                'description'    => 'Electric kettle, 1.7 litres. Works perfectly.',
                'price'          => null,
                'listing_type'   => 'free',
                'item_condition' => 'like_new',
            ],
            [
                'user_id'        => 2,
                'category_id'    => 5,
                'title'          => 'Database Systems textbook',
                'description'    => 'Used in year 1. Some notes in pencil. Want to swap for a web development book.',
                'price'          => null,
                'listing_type'   => 'exchange',
                'item_condition' => 'fair',
            ],
        ];

        $this->table('listings')->insert($data)->saveData();
    }
}
