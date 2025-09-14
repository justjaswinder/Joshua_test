<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actor extends Model
{
    protected $fillable = [
        'email',
        'description',
        'first_name',
        'last_name',
        'address',
        'height',
        'weight',
        'gender',
        'age'
    ];

    protected $casts = [
        'age' => 'integer',
    ];

    public static function validationRules()
    {
        return [
            'email' => 'required|email|unique:actors,email',
            'description' => 'required|string|min:10',
        ];
    }
}
