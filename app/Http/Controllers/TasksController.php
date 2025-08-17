<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tasks\AddNewTask;
use App\Http\Requests\Tasks\UpdateTask;
use App\Models\Task;
use App\Service\TaskService;
use Illuminate\Http\Request;

class TasksController extends Controller
{
    public function __construct(){
        // $this->middleware("user_login")->except('index');
    }
    //
    public function index(){
        $tasks=TaskService::Tasks();
        return $tasks;
    }

    public function store(AddNewTask $request){
        $new=TaskService::CreateTask($request->validated());
        return $new;
    }
    public function update(UpdateTask $request,$id){
        // dd($id);

        $update=TaskService::UpdateTask($request->validated(),$id);
        return $update;
    }
    public function destroy(Task $task){
        $task->delete();
        return res_data('','تم المسح بنجاح',200);
    }
}
