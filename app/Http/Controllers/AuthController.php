<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(){
        return view('auth/login');
    }
    
    public function proseslogin(Request $request){
        $request->validate([
            'email'=>'required',
            'password'=>'required | min:8'
        ],[
            'email.required'=>'email tidak boleh kosong',
            'password.required'=>'password tidak boleh kosong',
            'password.min'=>'nggak boleh kurang dari 8 character'
        ]);

       $data = array(
            'email'=>$request->email,
            'password'=>$request->password,
       );
       
       if(Auth::attempt($data)){
        return redirect()->route('sbadmin');
       }else{
        return redirect()->back()->with('email', 'gagal login');
       }
    }
    
}
