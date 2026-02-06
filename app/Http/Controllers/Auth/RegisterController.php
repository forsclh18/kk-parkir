<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // validasi from
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'password' => 'required|min:1|confirmed',
            'role' => ''
        ]);

        // simpan ke data base
        $user = User::create([
            'nama_lengkap' => $request->name,
            'username' => $request->name,
            'password' => Hash::make($request->password),
        ]);
        
        // login otomatis setelah registrasi
        Auth::login($user);

        // redirect kedasbord atau halaman lain
        return 
        redirect()->route('dasboard')->with('succes', 'yeyyyyyy');
    }
}

