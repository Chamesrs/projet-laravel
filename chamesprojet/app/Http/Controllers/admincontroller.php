<?php

namespace App\Http\Controllers;
use App\Models\User;
use carbon\Carbon;
use App\Models\Message;
use Illuminate\Http\Request;

class admincontroller extends Controller
{
    public function Dashboard(){
        $message= Message::all();
        $justCree = User::where('created_at', '>', Carbon::now()->subDays(5))->get();
        return view('admin.dashboard')->with("justCree",$justCree)->with("message",$message);
    }

    public function ListeMessage(){
        $message= Message::all();
        return view('admin.dashboard')->with("justCree",$justCree)->with("message",$message);
    }
}
