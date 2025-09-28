<?php

namespace App\Http\Controllers;
use App\Models\Commande;
use App\Models\L_commande;
use App\Models\Category;
use carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use App\Models\Message;
use Illuminate\Support\Facades\DB;

class CommandeController extends Controller
{
    public function store(Request $req){
    //dd
    $commande = Commande::where('user_id',Auth::user()->id)->where('etat','en cours')->first();


    ///creation
    if($commande){
        $lc= new L_commande();
        $lc->qte=$req->qte;
        $lc->product_id=$req->idproduct;
        $lc->commande_id=$commande->id;
        $lc->save();
        return redirect('/panier')->with('success','success');


    }else{
        $commande=new commande();
        $commande->user_id =Auth::user()->id;
        if($commande->save()){
            //creation 
            $lc= new L_commande();
            $lc->qte=$req->qte;
            $lc->product_id=$req->idproduct;
            $lc->commande_id=$commande->id;
            $lc->save();
            return redirect('/panier')->with('success','success');
        }else{
            return redirect()->back()->with('error','error');
        }
    }
}
public function cart(){
    $categorys=Category::all();
    $commande=Commande::where('user_id',Auth::user()->id)->where('etat','en cours')->first();
    //dd($commande->L_commande);
    if($commande &&  $commande->l_commande()){
    $total=DB::table('l_commandes')
    ->join('products','l_commandes.product_id','=','products.id')
    ->where('l_commandes.commande_id',$commande->id)
    ->selectRaw('SUM(products.price * l_commandes.qte) as total')
    ->value('total');
    $orderCount = $commande->l_commande->count();

    }
    else{
        $total = 0;
        $orderCount = 0;
        
    }
    return view('users.panier')->with('commande',$commande)->with('total',$total)->with('categorys',$categorys)->with('orderCount', $orderCount);
}
public function destroy($id){
    $lignecommande=L_commande::findOrfail($id);
    $lignecommande->delete();
    
    return redirect()->route('cart')->with('success','Produit supprime du panier avec success');
}

public function clear(){
    $commande=commande::where('user_id',Auth::user()->id)->where('etat','en cours')->first();

    if($commande){
        L_commande::where('commande_id',$commande->id)->delete();
    
    return redirect()->route('cart')->with('success','Produits supprime du panier avec success');
    }
    return redirect()->route('cart')->with('error','Aucun panier trouve');

}
public function updateEtatCommande()
{
    $commande=Commande::where('user_id',Auth::user()->id)->where('etat','en cours')->first();
   if(!$commande){
   return redirect()->route('cart')->with('error','aucune commande en cours trouve');
}

    if($commande->etat !== 'en cours'){
        return redirect()->route('cart')->with('error','la commande ne peut pas etre confirmee');
    }
    if($commande &&  $commande->l_commande()){

       $commande->etat = 'paye';
        $commande->save();

        L_commande::where('commande_id',$commande->id)->delete();

     return redirect()->route('cart')->with('success','commande confirme  avec success');
     
      
   }

   
}
public function ListeCommande(){
    $commandes = Commande::all();
    $message= Message::all();
    $lignecommandes = L_commande::all();
    $justCree = User::where('created_at', '>', Carbon::now()->subDays(5))->get();
    return view('admin.orders.liste')->with("commande",$commandes)->with("lignecommandes",$lignecommandes)->with("justCree",$justCree)->with("justCree",$justCree)->with("message",$message);
}


}