<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login() {
        return view('auth.login');
    }

    public function dologin(LoginRequest $request) {
        $credentials = $request->validated();
        if(Auth::attempt($credentials) && Auth::user()->role == 'admin'){
            session()->regenerate();
            return redirect()->intended(route('admin.user.index'));
        }
        elseif(Auth::attempt($credentials) && Auth::user()->role == 'maintenancier') {
            session()->regenerate();
            return redirect()->intended(route('maintenancier.biens.index'));
        } elseif(Auth::attempt($credentials) && Auth::user()->role == 'chef') {
            session()->regenerate();
            return redirect()->intended(route('chef.bons.index'));
        } elseif(Auth::attempt($credentials) && Auth::user()->role == 'consultant') {
            session()->regenerate();
            return redirect()->intended(route('consultant.affectations'));
        }
        return back()->withErrors([
            'matricule'=> 'Matricule invalide.'
        ])->onlyInput('matricule');
    }

    public function logout() {
        Auth::logout();
        return to_route('login')->with('success', 'Vous êtes bien déconnecté.');
    }
}
