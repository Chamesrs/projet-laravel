<?php

namespace App\Models;
use App\Models\Product;
use App\Models\Commande;
use Illuminate\Database\Eloquent\Model;

class L_commande extends Model
{
    public function commande(){
        return $this->belongsTo(Commande::class,'commande_id','id');
    }

    public function product(){
        return $this->belongsTo(Product::class,'product_id','id');
    }

   // use HasFactory;
}
