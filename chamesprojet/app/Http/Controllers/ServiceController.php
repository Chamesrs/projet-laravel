<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use carbon\Carbon;
use App\Models\Service;
use App\Models\Message;
class ServiceController extends Controller
{
   

    public function Addservice(Request $request){
        //dd
        $request->validate([
            'name'=>'required',
            'description'=>'required']);
            $c=new Service();
            $c->name=$request->name;
            $c->description=$request->description;
            if($c->save()){
                return redirect()->back();
             } else{
                return "erreur d\'ajoute";
            
            }

    }
    public function ListeService(){
        $service= Service::all();
        $message= Message::all();
        $justCree = User::where('created_at', '>', Carbon::now()->subDays(2))->get();
        return view ('admin.service.liste',compact('service'))->with("justCree",$justCree)->with("message",$message);


    }
    public function Delete(Request $req){
        $service= Service::find($req->id);
        $service->delete();
        return redirect()->route('serviceliste');
    }



}
