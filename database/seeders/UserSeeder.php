<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'Администратор')->first();
        $teacherRole = Role::where('name', 'Преподаватель')->first();
        $studentRole = Role::where('name', 'Студент')->first();

        $user1 = User::create([
            'login' => 'admin',
            'last_name' => 'Иванов',
            'first_name' => 'Иван',
            'second_name' => 'Иванович',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);

        $user1->roles()->attach([$adminRole->id]);

        $user2 = User::create([
            'login' => 'teacher',
            'last_name' => 'Петров',
            'first_name' => 'Иван',
            'second_name' => 'Петрович',
            'email' => 'example@example.com',
            'password' => Hash::make('password'),
        ]);

        $user2->roles()->attach([$teacherRole->id]);

        $user3 = User::create([
            'login' => 'student',
            'last_name' => 'Сидоров',
            'first_name' => 'Иван',
            'second_name' => 'Сидорович',
            'email' => 'example1@example.com',
            'password' => Hash::make('password'),
        ]);

        $user3->roles()->attach([$studentRole->id]);
    }
}
