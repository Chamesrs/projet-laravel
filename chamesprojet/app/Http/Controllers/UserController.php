<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use carbon\Carbon;
use App\Models\Service;
use App\Models\Commande;
use App\Models\L_commande;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function Template(){
        $produits= Product::all();
        $categorys=Category::all();
        $justArrivedProducts = Product::where('created_at', '>', Carbon::now()->subDays(3))->get();
        
        return view('users.template')->with("produits",$produits)->with('categorys',$categorys)->with('justArrivedProducts',$justArrivedProducts);
    }

    public function ListeProduit($categoryId){
        $produits= Product::byCategory($categoryId)->get();
        $categorys=Category::all();
        $justArrivedProducts = Product::where('created_at', '>', Carbon::now()->subDays(3))->get();
        return view('users.template')->with("produits",$produits)->with('categorys',$categorys)->with('justArrivedProducts',$justArrivedProducts);;


    }
    public function filterByName(Request $request){
        $productName =$request->input('name');
        $produits =Product::where('name','like',"%$productName%")->get();
        $categorys=Category::all();
        $justArrivedProducts = Product::where('created_at', '>', Carbon::now()->subDays(3))->get();
        return view('users.template')->with("produits",$produits)->with('categorys',$categorys)->with('justArrivedProducts',$justArrivedProducts);
    }
    public function detailProduct($id_produit){
        $produit= Product::find($id_produit);
        $categorys=Category::all();
        return view('users.detail-product',compact('produit'))->with('categorys',$categorys);

    }
    public function Contact(){
        $produits= Product::all();
        $categorys=Category::all();
        return view('users.contact')->with("produits",$produits)->with('categorys',$categorys)->with('success', 'Message envoyé avec succès.');
    }
    public function produit(){
        $produits= Product::all();
        $categorys=Category::all();
        return view('users.produit')->with("produits",$produits)->with('categorys',$categorys);
    }

    public function service(){
        $produits= Product::all();
        $categorys=Category::all();
        $service=Service::all();
        return view('users.service')->with("produits",$produits)->with('categorys',$categorys)->with('service',$service);
    }
    public function propos(){
        $produits= Product::all();
        $categorys=Category::all();
        
        return view('users.a-propos')->with("produits",$produits)->with('categorys',$categorys);
        
    }
    public function panier(){
        $produits= Product::all();
        $categorys=Category::all();
       
        return view('users.panier')->with("produits",$produits)->with('categorys',$categorys);
    }
    public function filterByPrice(Request $request){
        
        $minPrice=$request->input('min_price',0);
        $maxPrice=$request->input('max_price',PHP_INT_MAX);
        $produits = Product::whereBetween('price',[$minPrice,$maxPrice])->get();
      
        $justArrivedProducts = Product::where('created_at', '>', Carbon::now()->subDays(3))->get();
        $categorys=Category::all();
          
      
        return view('users.template',compact('produits'))->with('categorys',$categorys)->with('justArrivedProducts',$justArrivedProducts);
    }
}
