<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\YoutubeController;
use Illuminate\Support\Facades\File;

class UserOtp extends Model
{
    protected $table = 'user_otp';
    protected $fillable = ['code', 'status', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

}
