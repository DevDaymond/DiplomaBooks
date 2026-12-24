<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['name' => 'কম্পিউটার', 'code' => 'CST'],
            ['name' => 'ইলেকট্রিক্যাল', 'code' => 'ET'],
            ['name' => 'সিভিল', 'code' => 'CT'],
            ['name' => 'মেকানিক্যাল', 'code' => 'MT'],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(
                ['code' => $department['code']],
                ['name' => $department['name']],
            );
        }
    }
}
