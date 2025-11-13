<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        
        $user = User::all();


        return view('datakar',compact('user'));
    }


    public function store(Request $request){
        //validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'jabatan' => 'required|string|max:100',
        ],[
            'name.required' => 'Nama harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'jabatan.required' => 'Jabatan harus diisi.',
        ]);

        // simpan data ke database
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'jabatan' => $request->jabatan,
        ]);

        // redirect ke halaman data karyawan dengan pesan sukses
        session()->flash('success', 'Data karyawan berhasil ditambahkan.');
        return redirect()->route('datakar');
        
    }

    // public function destroy($id){
    //     $user = User::findOrFail($id);
    //     $user->delete();


    //     // redirect ke halaman data karyawan dengan pesan sukses
    //     session()->flash('success', 'Data karyawan berhasil dihapus.');
    //     return redirect()->route('datakar');
    // }

    // public function update(User $id){
    //     $user = User::findOrFail($id);
    //     return view('edit', compact('user'));

    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
    //         'jabatan' => 'required|string|max:100',
    //     ],[
    //         'name.required' => 'Nama harus diisi.',
    //         'email.required' => 'Email harus diisi.',
    //         'email.email' => 'Email tidak valid.',
    //         'email.unique' => 'Email sudah terdaftar.',
    //         'jabatan.required' => 'Jabatan harus diisi.',
    //     ]);
    // }

}
