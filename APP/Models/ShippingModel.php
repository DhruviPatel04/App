<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ShippingType extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'shipping_types';
    protected $fillable = [
        'name',
        'status'
    ];
}

class ShippingModel extends Model
{
     protected $connection = 'mongodb';
    protected $collection = 'shippings';
    protected $fillable = [
        'type',
        'price',
        'status'
    ];   
}