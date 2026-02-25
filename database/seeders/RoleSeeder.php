<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::query()->upsert([
            ['role_name' => 'Admin'],
            ['role_name' => 'Teacher'],
        ], ['role_name']);
    }
}
