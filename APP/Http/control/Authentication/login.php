<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers as AuthenticationUsers;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\User;
use Illuminate\Support\Facades\Auth as Authentication;

class AuthLoginController extends Controller
{
    use AuthenticationUsers;

    protected $redirectPath = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('guest')->except('signOut');
    }

    public function socialRedirect($service)
    {
        return Socialite::driver($service)->redirect();
    }

    public function socialHandle($service)
    {
        $socialData = Socialite::driver($service)->stateless()->user();
        $existingUser = User::where('email', $socialData->getEmail())->first();

        if ($existingUser) {
            Authentication::login($existingUser);
            return redirect('/')->with('success', 'Logged in using ' . ucfirst($service));
        }

        User::create([
            'name'        => $socialData->getName(),
            'email'       => $socialData->getEmail(),
            'image'       => $socialData->getAvatar(),
            'provider_id' => $socialData->getId(),
            'provider'    => $service,
        ]);

        return redirect()->route('home');
    }

    public function validateCredentials(Request $input)
    {
        return [
            'email'    => $input->email,
            'password' => $input->password,
            'status'   => 'active',
            'role'     => 'admin'
        ];
    }
}
