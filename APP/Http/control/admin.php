<?php

namespace App\Http\Control;

use Illuminate\Http\Request;
use App\Models\Settings;
use App\User;
use App\Rules\MatchOldPassword;
use Hash;
use Carbon\Carbon;
use Spatie\Activitylog\Models\Activity;
use MongoDB\BSON\UTCDateTime;

class Admin extends Control
{
    public function index()
    {
        $startDate = Carbon::today()->subDays(6);

        $data = User::raw(function ($collection) use ($startDate) {
            return $collection->aggregate([
                [
                    '$match' => [
                        'created_at' => [
                            '$gte' => new UTCDateTime($startDate->getTimestamp() * 1000)
                        ]
                    ]
                ],
                [
                    '$project' => [
                        'day' => ['$dayOfMonth' => '$created_at'],
                        'day_name' => ['$dayOfWeek' => '$created_at']
                    ]
                ],
                [
                    '$group' => [
                        '_id' => [
                            'day' => '$day',
                            'day_name' => '$day_name'
                        ],
                        'count' => ['$sum' => 1]
                    ]
                ],
                [
                    '$sort' => ['_id.day' => 1]
                ]
            ]);
        });

        $dayNames = [
            1 => 'Sunday',
            2 => 'Monday',
            3 => 'Tuesday',
            4 => 'Wednesday',
            5 => 'Thursday',
            6 => 'Friday',
            7 => 'Saturday'
        ];

        $array = [['Name', 'Number']];

        foreach ($data as $item) {
            $dayNameNumber = $item['_id']['day_name'] ?? null;
            $dayName = $dayNames[$dayNameNumber] ?? 'Unknown';
            $count = $item['count'] ?? 0;

            $array[] = [$dayName, $count];
        }

        return view('backend.index')->with('users', json_encode($array));
    }

    public function profile()
    {
        $profile = Auth()->user();
        return view('backend.users.profile')->with('profile', $profile);
    }

    public function profileUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->all();
        $status = $user->fill($data)->save();
        if ($status) {
            request()->session()->flash('success', 'Successfully updated your profile');
        } else {
            request()->session()->flash('error', 'Please try again!');
        }
        return redirect()->back();
    }

    public function settings()
    {
        $data = Settings::first();
        return view('backend.setting')->with('data', $data);
    }

    public function settingsUpdate(Request $request)
    {
        $this->validate($request, [
            'short_des' => 'required|string',
            'description' => 'required|string',
            'photo' => 'required',
            'logo' => 'required',
            'address' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
        ]);
        $data = $request->all();
        $settings = Settings::first();
        $status = $settings->fill($data)->save();
        if ($status) {
            request()->session()->flash('success', 'Setting successfully updated');
        } else {
            request()->session()->flash('error', 'Please try again');
        }
        return redirect()->route('admin');
    }

    public function changePassword()
    {
        return view('backend.layouts.changePassword');
    }

    public function changPasswordStore(Request $request)
    {
        $request->validate([
            'current_password' => ['required', new MatchOldPassword],
            'new_password' => ['required'],
            'new_confirm_password' => ['same:new_password'],
        ]);

        User::find(auth()->user()->id)->update(['password' => Hash::make($request->new_password)]);

        return redirect()->route('admin')->with('success', 'Password successfully changed');
    }

    public function userPieChart(Request $request)
    {
        $startDate = Carbon::today()->subDays(6);
        $startMongoDate = new UTCDateTime($startDate->startOfDay()->timestamp * 1000);

        $data = User::raw(function ($collection) use ($startMongoDate) {
            return $collection->aggregate([
                ['$match' => ['created_at' => ['$gte' => $startMongoDate]]],
                [
                    '$group' => [
                        '_id' => [
                            'day' => ['$dayOfMonth' => '$created_at'],
                            'dayOfWeek' => ['$dayOfWeek' => '$created_at'],
                        ],
                        'count' => ['$sum' => 1],
                    ]
                ],
                ['$sort' => ['_id.day' => 1]],
            ]);
        });

        $days = ['', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        $array[] = ['Name', 'Number'];
        foreach ($data as $key => $item) {
            $dayName = $days[$item->_id['dayOfWeek']];
            $array[] = [$dayName, $item->count];
        }

        return view('backend.index')->with('course', json_encode($array));
    }
}
