<?php

namespace App\Models;
use App\Models\L_commande;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable =['name','description','price','qte','photo','category_id'];

    public function category():mixed
    {
        return $this->belongsTo (category::class);
}

public function lignecommande():mixed
{
    //hasmany
    return $this->hasMany(L_commande::class,'product_id','id');
}
public function scopeByCategory($query,$categoryId)
{
    return $query->where('category_id',$categoryId);
}
}
