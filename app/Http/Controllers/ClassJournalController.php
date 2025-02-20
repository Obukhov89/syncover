<?php


namespace App\Http\Controllers;


use App\Models\ClassJournal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ClassJournalController extends Controller
{
    /**
     * @var ClassJournal
     */
    private $journal;

    public function __construct()
    {
        $this->journal = new ClassJournal();
    }
    public function check_journal(Request $request)
    {
        $id_group = $request->id_group;
        $id_disciple = $request->id_disciple;

        return $this->journal->check_journal($id_group, $id_disciple);
    }

    public function create_journal(Request $request)
    {
        $id_group = $request->id_group;
        $id_disciple = $request->id_disciple;
        $id_teacher = $request->id_teacher;
        $date = date('Y-m-d');

        return $this->journal->new_journal($id_group, $id_disciple, $id_teacher, $date);
    }


    public function get_list_students(Request $request)
    {
        $query = DB::select('select `id`, `last_name`, `first_name`, `second_name` from `users` left join `students`
        on `students`.`idUser` = `users`.`id` where `students`.`idGroup` = :idGroup', ['idGroup' => $request->id_group]);

        return $query;
    }
}
