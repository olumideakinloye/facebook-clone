<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function logout(){
        auth()->guard()->logout();
        return redirect('/');
    }
    public function login(Request $request){
        $fields = $request->validate([
            'loginName' => ['required'],
            'loginPassword' => ['required']
        ]);
        if (auth()->guard()->attempt(['name' => $fields['loginName'], 'password' => $fields['loginPassword']])) {
            $request->session()->regenerate();
        }
        return redirect('/');
    }
    public function registerUser(Request $request){
        $fields = $request->validate([
            'name' => ['required', 'min:3', 'max:10', Rule::unique('users', 'name')],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => ['required', 'min:8', 'max:15']
        ]);
        $fields['password'] = bcrypt($fields['password']);
        $user = User::create($fields);
        auth()->guard()->login($user);
        return redirect('/');
    }
    
}
