<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    //
    public $fillable=['user_id','title','status'];
    public $casts=[
        'user_id'=>'int',
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
}