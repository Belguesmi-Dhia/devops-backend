<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = new User();
        $admin->firstname = "student";
        $admin->lastname = "student";
        $admin->status = "ACTIVE";
        $admin->email = "student@gmail.com";
        $admin->password = "password";
        $admin->diploma_id = 1;
        $admin->username = "student";
        $admin->save();
        $admin->assignRole('student');

    }
}
