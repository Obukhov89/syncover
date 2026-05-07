<?php

namespace App\Http\Controllers;

use App\Services\TestService;
use Illuminate\Http\Request;

class TestController extends Controller
{
    protected TestService $testService;

    public function __construct(TestService $testService)
    {
        $this->testService = $testService;
    }

    public function save(Request $request)
    {
        $data = $request->all();
        try {
            return $this->testService->save($data);
        } catch (\Exception $exception) {
            return response()->json(['error' => $exception->getMessage()]);
        }
    }

    public function getTestsName(){
        return response()->json($this->testService->getTestsName());
    }

    public function linkTestToCourse(Request $request){
        $data = $request->all();
        return response()->json($data);
    }
}
