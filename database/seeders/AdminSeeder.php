<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash; // Add this line to import the Hash class

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = new User();
        $admin->firstname = "admin";
        $admin->lastname = "admin";
        $admin->status = "ACTIVE";
        $admin->email = "admin@gmail.com";
        $admin->password = Hash::make("password");
        $admin->username = "admin";
        $admin->save();
        $admin->assignRole('admin');

    }
}
