<?php

namespace App\Models;
use App\Models\L_commande;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    public function L_commande(){
        return $this->hasMany(L_commande::class,'commande_id','id');
    }

    public function User(){
        return $this->belongsTo(User::class,'user_id','id');
    }
}
