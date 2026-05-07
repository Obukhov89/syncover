<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResolutionActions extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('resolution_actions')->insert([
            [
                'code'=> 'create',
                'name'=> 'Создание',
            ],
            [
                'code'=> 'read',
                'name'=> 'Чтение',
            ],
            [
                'code'=> 'update',
                'name'=> 'Редактирование',
            ],
            [
                'code'=> 'delete',
                'name'=> 'Удаление',
            ],
            [
                'code'=> 'export',
                'name'=> 'Выгрузка данных',
            ],
            [
                'code'=> 'import',
                'name'=> 'Загрузка данных',
            ],
            [
                'code'=> 'archive',
                'name'=> 'Архивирование',
            ]
        ]);
    }
}
