<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;




class AuthController extends Controller
{
    public function index(){
        return view('login');
    }
    public function dash(){
        return view('dashboard');
    }
     
     public function buku(){
        return view('buku');
    }
     public function pengunjung(){
        return view('pengunjung');
    }
     public function khusus(){
        return view('khusus');
    }
     public function pesan(){
        return view('pesan');
    }
     public function usert(){
        return view('user.tambahulasan');
    }
     

     private function getUser() :array{
        return[
            [
            'username'=>'admin',
            'password'=>'$2y$12$CaOXM5Z6rRvojdKM3qgxDuErtQ28ee6xFcEKltw/HT62M4l06pmSe',
            'nama'=>'admin'
        ],
        [
            'username'=>'user',
            'password'=>'$2y$12$Ff2nOjHSd5QGbBYxU4N7eekS/xYeg6yDmeTe3/dYQ6gplMkBsh5Ru',
            'nama'=>'divyazeti amira hessa'
        ],
    ];
    }

     //login
     public function login(Request $request){
        $auth=$request->only('username','password');
        foreach($this->getUser() as $user){
            if($user['username']==$auth['username']
                && Hash::check($auth['password'],$user['password'])
            ){
                Session::put('user',$user);
                return redirect()->route ('dashboard');
            }
        }
        return back()->with('error', 'Username atau Password salah!');

     }
     Public function dashboard(){
        if(!Session::has('user')){
            return view('login');
        }
        $user=Session::get('user');
        return view('dashboard',compact('user'));
     }


    }
    
    

