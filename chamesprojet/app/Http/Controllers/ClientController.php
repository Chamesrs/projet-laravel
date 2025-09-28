<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use carbon\Carbon;
use App\Models\Message;
class ClientController extends Controller
{
    public function ListeClient(){
        $client= User::all();
        $message= Message::all();
        $justCree = User::where('created_at', '>', Carbon::now()->subDays(2))->get();
        return view ('admin.client.liste')->with("client",$client)->with("justCree",$justCree)->with("message",$message);


    }
    public function Delete(Request $req){
      $client= User::find($req->id);
      $client->delete();
      return redirect()->route('Clientliste');
    }
}