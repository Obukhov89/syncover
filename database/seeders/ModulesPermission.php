<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModulesPermission extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permission1 = Permission::create([
           'code' => 'class_journal',
           'name' => 'Классный журнал',
           'description' => 'Управление посещаемостью занятий учащимися'
        ]);

        $permission2 = Permission::create([
            'code' => 'group',
            'name' => 'Класс/группа студентов',
            'description' => 'Управление классами или учебными группами'
        ]);

        $permission3 = Permission::create([
            'code' => 'disciple',
            'name' => 'Учебная дисциплина',
            'description' => 'Управление учебными дисциплинами или предметами'
        ]);

        $permission4 = Permission::create([
            'code' => 'lecture',
            'name' => 'Урок/лекция',
            'description' => 'Управление содержанием уроков и лекций'
        ]);

        $permission5 = Permission::create([
            'code' => 'exercise',
            'name' => 'Тесты/упражнения',
            'description' => 'Создание и управление тестированием и упражнениями для самостоятельной работы'
        ]);

        $permission6 = Permission::create([
            'code' => 'lesson_shedule',
            'name' => 'Расписание занятий',
            'description' => 'Создание и управление расписанием занятий'
        ]);

        $permission7 = Permission::create([
            'code' => 'journal',
            'name' => 'Дневник',
            'description' => 'Управление дневниковыми записями учащихся'
        ]);

        $permission8 = Permission::create([
            'code' => 'user',
            'name' => 'Позьзователи',
            'description' => 'Управление пользователями'
        ]);
    }
}
