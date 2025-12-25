<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Role::create(
            ['name' => 'admin',
             'description' => 'Full access to everything']
        );

        Role::create(
            ['name' => 'editor',
             'description'=> 'Can edit document']
        );

        Role::create(
            ['name' => 'viewer',
             'description' => 'Can only view document']
        );



    }
}
