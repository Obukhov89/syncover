<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ClassJournal extends Model
{
    public function check_journal($id_group, $id_disciple)
    {
        $query = DB::select("select * from `journal` where `id_group` =:id_group and `id_disciple` = :id_disciple",
        ['id_group' => $id_group, 'id_disciple' => $id_disciple]);

        return $query;
    }

    public function new_journal($id_group, $id_disciple, $id_teacher, $date)
    {
        return DB::table('journal')->insert([
            'id_group' => $id_group,
            'id_teacher' => $id_teacher,
            'id_disciple' => $id_disciple,
            'date_create' => $date
        ]);
    }
}
