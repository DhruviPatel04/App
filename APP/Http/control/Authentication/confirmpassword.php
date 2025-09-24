<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\ConfirmsPasswords as AuthenticationConfirmer;

class PasswordVerifyController extends Controller
{
    use AuthenticationConfirmer;

    protected $pathAfterConfirm = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('authentication');
    }
}
