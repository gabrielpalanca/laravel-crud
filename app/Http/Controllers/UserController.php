<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(){
        $users = User::all(); //SELECT * FROM users;
        return view('users', ['users'=>$users]);
    }
    public function form(){
        return view('user-form');
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|string|unique:users,email',
            'password'=>'required|string|min:6|confirmed'
        ]);

        $name = $request->input('name');
        $email = $request->input('email');
        $password_confirmation = $request->input('password_confirmation');
        $password = Hash::make($password_confirmation);

        User::factory()->create([
            "name" => $name,
            "email" => $email,
            "password" => $password
        ]);

        return redirect()->route('users.form')->with('success_message', "User created succesfully!");
    }
    public function delete($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success_message', "User deleted succesfully!");
    }

    public function edit($id){
        $user_details = User::findOrFail($id);
            return view('user-form-edit', ['user' => $user_details]);
    }

    public function update(Request $request, User $user){
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|string|unique:users,email',
            'password'=>'required|string|min:6|confirmed'
        ]);

        $user->update($request->all());

        return redirect()->route('users.form')->with('success_message', "USer updated successfully!");
    }
}

