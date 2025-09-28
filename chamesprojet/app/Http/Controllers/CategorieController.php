<?php

namespace App\Http\Controllers;
use App\Models\User;
use carbon\Carbon;
use App\Models\Message;
use Illuminate\Http\Request;
use App\Models\Category;
class CategorieController extends Controller
{
    
    public function Addcategorys(Request $request){
        //dd
        $request->validate([
            'name'=>'required',
            'description'=>'required']);
            $c=new Category();
            $c->name=$request->name;
            $c->description=$request->description;
            if($c->save()){
                return redirect()->back();
             } else{
                return "erreur d\'ajoute";
            
            }

    }
    public function ListeCategory(){
        $category= Category::paginate(2);
        $message= Message::all();
        $justCree = User::where('created_at', '>', Carbon::now()->subDays(2))->get();
        return view ('admin.categories.liste',compact('category'))->with("justCree",$justCree)->with("message",$message);


    }
    public function Delete(Request $req){
        $category= Category::find($req->id);
        $category->delete();
        return redirect()->route('categorieliste');
    }


    public function updateform( $id){
        $category = Category::find($id);
        return view ('admin.categories.update')->with("category",$category);
    }


    public function Update(Request $request, $id)
    {
    
        $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);

        
        $category = Category::find($id);

        if ($category) {
            
            $category->name = $request->name;
            $category->description = $request->description;

            if ($category->save()) {
                return redirect()->route('categorieliste');
            } else {
                return "Erreur lors de la mise à jour";
            }
        } else {
            return "Catégorie non trouvée";
        }
    }






 
}
