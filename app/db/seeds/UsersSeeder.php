<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class UsersSeeder extends AbstractSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeders is available here:
     * https://book.cakephp.org/phinx/0/en/seeding.html
     */

    public function run(): void
    {
        $data = [
            [
                'first_name'          => 'Admin',
                'last_name'           => 'UniFind',
                'email'               => 'admin@unifind.test',
                'password_hash'       => password_hash('Admin123!', PASSWORD_DEFAULT),
                'role'                => 'admin',
                'verification_status' => 'approved',
            ],
            [
                'first_name'          => 'Test',
                'last_name'           => 'Student',
                'email'               => 'student@unifind.test',
                'password_hash'       => password_hash('Student123!', PASSWORD_DEFAULT),
                'role'                => 'student',
                'verification_status' => 'approved',
            ],
        ];

        $this->table('users')->insert($data)->saveData();
    }
}
