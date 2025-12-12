<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register() {
        return view('auth.register');
    }

    public function doregister(RegisterRequest $request) {
        $user = $request->validated();
        $user['password'] = Hash::make($user['password']);

        User::create($user);
        return to_route('login')->with('success', 'Enregistré.');
    }
    
}
