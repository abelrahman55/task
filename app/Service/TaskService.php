<?php

namespace App\Service;

use App\Models\Task;

class TaskService{
    static function Tasks(){
        $tasks=Task::get(['id','status','title']);
        return res_data($tasks,'',200);
    }
    static function CreateTask($data){
        $user = auth()->user();
        $data['user_id']= $user->id;
        $new=Task::create($data);
        if($new){
            return res_data('','تمت الاضافه بنجاح',201);
        }
        return res_data('','فشل فى الاضافه',400);
    }

    static function UpdateTask($data,$id){
        $task=Task::where('id',$id)->first();
        if(!$task){
            return res_data('','لا يتواجد',400);
        }
        $update=$task->update($data);
        if($update){
            return res_data('','تم التحديث بنجاح',200);
        }
        return res_data('','لم يتم التحديث',400);
    }
}