<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use carbon\Carbon;
use App\Models\Message;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function ListeProduit(){
        $produits= Product::paginate(4);
        $categorys=Category::all();
        $message= Message::all();
        $justCree = User::where('created_at', '>', Carbon::now()->subDays(2))->get();
        return view ('admin.produit.liste')->with("produits",$produits) ->with('categorys',$categorys)->with("justCree",$justCree)->with("message",$message);


    }

    public function AddProduit(Request $request){
        //dd
            $p=new Product();
            $p->name=$request->name;
            $p->description=$request->description;
            $p->price=$request->price;
            $p->qte=$request->qte;
            $p->category_id=$request->category_id;


            $newname=uniqid();
            $image=$request->file('photo');
            $newname.="." .$image->getClientOriginalExtension();
            $destinationPath ='uploads';
            $image->move($destinationPath,$newname);

            $p->photo=$newname;
            if($p->save()){
                return redirect()->back();
             } else{
                return "erreur d\'ajoute";
            
            }

    }
    public function Delete(Request $req){
        $produits= Product::find($req->id);
        $produits->delete();
        return redirect()->route('Produitliste');
    }

    public function updateform( $id){
        $produits = Product::find($id);
        $message= Message::all();
        $justCree = User::where('created_at', '>', Carbon::now()->subDays(2))->get();
        return view ('admin.produit.update')->with("produits",$produits)->with("justCree",$justCree)->with("message",$message);;
    }

    public function Update(Request $request, $id){
        $produits = Product::find($id);

        if ($produits) {
            
            $produits->name=$request->name;
            $produits->description=$request->description;
            $produits->price=$request->price;
            $produits->qte=$request->qte;

            $newname=uniqid();
            $image=$request->file('photo');
            $newname.="." .$image->getClientOriginalExtension();
            $destinationPath ='uploads';
            $image->move($destinationPath,$newname);

            $produits->photo=$newname;

            if ($produits->save()) {
                return redirect()->route('Produitliste');
            } else {
                return "Erreur lors de la mise à jour";
            }
        } else {
            return "produit non trouvée";
        } 




}
}
