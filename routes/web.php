<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\LectureController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\DisciplineController;
use App\Http\Controllers\ClassJournalController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('app');
});

Route::post('/login', [UserController::class, 'login']);

Route::get('/getAllUsers', [userController::class, 'getAllUsers']);
Route::post('/getUserById', [userController::class, 'getUserById']);
Route::get('/getAllPermissionsAndRoles', [PermissionController::class, 'getPermissionsAndActions']);

Route::get('/getGroups', [GroupController::class, 'getAllGroups']);
Route::post('/getDiscipline', [DisciplineController::class, 'get_discipline']);
Route::post('/check_journal', [ClassJournalController::class, 'check_journal']);
Route::post('/createJournal', [ClassJournalController::class, 'create_journal']);
Route::post('/getListStudents', [ClassJournalController::class, 'get_list_students']);

Route::post('/saveTest', [TestController::class, 'save']);
Route::get('/getTestsName', [TestController::class, 'getTestsName']);
Route::post('/linkTest', [TestController::class, 'linkTestToCourse']);

Route::post('saveCourse', [CourseController::class, 'saveCourse']);
Route::get('/getCourses', [CourseController::class, 'getAllCourses']);

Route::post('/saveLecture', [LectureController::class, 'newLecture']);
Route::post('/getAllLecturesWithCourse', [LectureController::class, 'getLecturesWithCourse']);
Route::post('/lectureGetById', [LectureController::class, 'lectureGetById']);
Route::get('/{vue_capture?}', function () {
    return view('app');
})->where('vue_capture', '[\/\w\.-]*');
