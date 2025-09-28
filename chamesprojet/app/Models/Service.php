<?php

namespace App\Models;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{

   

    
    public function User(){
        return $this->hasMany(User::class,'user_id','id');
    }

}
