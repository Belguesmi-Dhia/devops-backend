<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = new User();
        $admin->firstname = "Super";
        $admin->lastname = "admin";
        $admin->status = "ACTIVE";
        $admin->email = "SuperAdmin@gmail.com";
        $admin->password = "password";
        $admin->username = "superadmin";
        $admin->save();
        $admin->assignRole('superadmin');

    }
}
