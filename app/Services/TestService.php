<?php

namespace App\Services;

use App\Models\Test;
use Illuminate\Support\Facades\DB;

class TestService
{
    public function save(array $data): Test
    {
        return DB::transaction(function () use ($data) {
            $test = Test::create([
                'test_name' => $data['test_name'],
                'id_course' => intval($data['id_course']),
                'count_question' => intval($data['count_questions']),
            ]);

            foreach ($data['questions'] as $questionData) {
                $question = $test->question()->create([
                    'id_test' => $test->id,
                    'text' => $questionData['text'],
                    'type_question' => $questionData['type_question'],
                ]);

                if ($questionData['type_question'] === '3') {
                    foreach ($questionData['answers'] as $answerData) {
                        $question->answers()->create([
                            'key' => $answerData['key'],
                            'pair_question' => $answerData['pair_question'],
                            'pair_answer' => $answerData['pair_answer'],
                            'right_answer' => $answerData['right_answer'],
                            'text' => '',
                        ]);
                    }
                } else {
                    foreach ($questionData['answers'] as $answerData) {
                        $question->answers()->create([
                            'text' => $answerData['text'],
                            'right_answer' => $answerData['right_answer'],
                        ]);
                    }
                }
            }

            return $test;
        });
    }

    public function getTestsName()
    {
        return Test::select('id', 'test_name')
            ->where('id_course', '=', null)
            ->get()
            ->toArray();
    }

    public function linkTestToCourse(array $data)
    {
        foreach ($data as $key => $val){

        }
    }
}
