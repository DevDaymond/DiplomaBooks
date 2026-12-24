<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $studentRole = Role::firstOrCreate(['name' => 'student']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@diplomabooks.local'],
            [
                'name' => 'Portal Admin',
                'password' => Hash::make('ChangeMe@123'),
            ]
        );
        $admin->assignRole($adminRole);

        $student = User::firstOrCreate(
            ['email' => 'student@diplomabooks.local'],
            [
                'name' => 'Demo Student',
                'password' => Hash::make('Student@123'),
            ]
        );
        $student->assignRole($studentRole);
    }
}
