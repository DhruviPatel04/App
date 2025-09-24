<?php

namespace App\Models;

use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class AppUser extends Authenticatable
{
    use Notifiable;

    protected $connection = 'mongodb';
    protected $collection = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'photo',
        'status',
        'provider',
        'provider_id'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime'
    ];

    public function userNotifications()
    {
        return $this->morphMany(\App\Models\Notification::class, 'notifiable')
                    ->orderBy('created_at', 'desc');
    }

    public function pendingNotifications()
    {
        return $this->morphMany(\App\Models\Notification::class, 'notifiable')
                    ->whereNull('read_at')
                    ->orderBy('created_at', 'desc');
    }

    public function userOrders()
    {
        return $this->hasMany('App\Models\Order', 'user_id', '_id');
    }
}