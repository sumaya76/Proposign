<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistrationRequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id', 'title', 'email', 'phone', 'message', 'status'
    ];

    protected $appends = ['user_info'];

    public function getUserInfoAttribute()
    {
        return User::where('id', $this->user_id)->first();
    }

}
