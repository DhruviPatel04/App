<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use App\User;

class UsersController extends Controller
{
    public function addNew(Request $req)
    {
        $req->validate([
            'fullname' => 'required|string|max:30',
            'email' => 'required|email:rfc,dns|unique:users,email',
            'password' => [
                'required',
                'string',
                Password::min(6)->mixedCase()->letters()->numbers()->symbols()
            ],
            'role_type' => 'required|in:admin,user',
            'account_status' => 'required|in:active,inactive',
            'avatar' => 'required|string',
        ]);

        $input = $req->all();
        $input['password'] = Hash::make($req->password);

        $insert = User::create($input);

        $insert
            ? session()->flash('success', 'User created successfully')
            : session()->flash('error', 'Failed to create user');

        return redirect()->route('users.index');
    }

    public function updateExisting(Request $req, $uid)
    {
        $userData = User::findOrFail($uid);

        $req->validate([
            'fullname' => 'required|string|max:30',
            'email' => [
                'required',
                'email',
                'email:rfc,dns',
                Rule::unique('users', 'email')->ignore($uid, 'id'),
            ],
            'role_type' => 'required|in:admin,user',
            'account_status' => 'required|in:active,inactive',
            'avatar' => 'required',
        ]);

        $payload = $req->all();
        $saved = $userData->fill($payload)->save();

        $saved
            ? session()->flash('success', 'User details updated')
            : session()->flash('error', 'Update failed');

        return redirect()->route('users.index');
    }

    public function remove($uid)
    {
        $target = User::findOrFail($uid);
        $deleted = $target->delete();

        $deleted
            ? session()->flash('success', 'User removed successfully')
            : session()->flash('error', 'Error while removing user');

        return redirect()->route('users.index');
    }

    public function showAll()
    {
        $allUsers = User::orderBy('id', 'ASC')->paginate(10);
        return view('backend.users.index')->with('users', $allUsers);
    }

    public function newForm()
    {
        return view('backend.users.create');
    }

    public function editForm($uid)
    {
        $userRecord = User::findOrFail($uid);
        return view('backend.users.edit')->with('user', $userRecord);
    }
}
