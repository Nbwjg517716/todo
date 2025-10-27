<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    //model of tasks 
    protected $fiilable = [
        'nome',
        'user_id',
        'description',
        'status',
    ],
   
    protected $casts = [
    
        'status' => 'boolean',
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }

}
