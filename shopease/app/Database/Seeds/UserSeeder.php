<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('users')->insertBatch([
            [
                'name'     => 'Administrator',
                'email'    => 'admin@shopease.test',
                'password' => password_hash('Admin12345', PASSWORD_DEFAULT),
                'role'     => 'admin',
            ],
            [
                'name'     => 'Customer Satu',
                'email'    => 'customer1@shopease.test',
                'password' => password_hash('Customer12345', PASSWORD_DEFAULT),
                'role'     => 'customer',
            ],
            [
                'name'     => 'Customer Dua',
                'email'    => 'customer2@shopease.test',
                'password' => password_hash('Customer12345', PASSWORD_DEFAULT),
                'role'     => 'customer',
            ],
        ]);
    }
}