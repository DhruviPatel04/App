<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\RegistersUsers as AuthenticationRegisters;

class AuthRegisterController extends Controller
{
    use AuthenticationRegisters;

    protected $redirectPath = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function checkInput(array $payload)
    {
        return Validator::make($payload, [
            'username' => ['required', 'string', 'max:255'],
            'user_email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'user_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    protected function addUser(array $payload)
    {
        return User::create([
            'name' => $payload['username'],
            'email' => $payload['user_email'],
            'password' => Hash::make($payload['user_password']),
        ]);
    }
}
