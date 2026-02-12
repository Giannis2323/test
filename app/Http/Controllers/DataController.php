<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Data;
use Illuminate\Http\Request;

class DataController extends Controller
{
    public function userView(){
        return view('data');
    }

    public function userStore(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:data,email',
        ]);

        Data::create([
            'name' => $request->name,
            'email' => $request->email
        ]);

        return redirect()->route('user-create')->with('success','Данные успешно отправлены');
    }
}
