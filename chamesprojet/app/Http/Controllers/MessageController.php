<?php

namespace App\Http\Controllers;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use carbon\Carbon;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function AddMessage(Request $request){
        //dd
        $request->validate([
            'message_c'=>'required']);
            $c=new Message();
            $c->user_id =Auth::user()->id;
            $c->message_c=$request->message_c;
            if($c->save()){
                return redirect()->back();
             } else{
                return "erreur d\'ajoute";
            
            }

    }
   
   

}
