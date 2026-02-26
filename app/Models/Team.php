<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Team extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = ['type', 'user_id', 'team_user_id', 'status', 'team_user_status'];

    public function userInfo()
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault([
            'name' => 'Unknown User',
            'email' => null,
        ]);
    }

    public function teamUserInfo()
    {
        return $this->belongsTo(User::class, 'team_user_id')->withDefault([
            'name' => 'Unknown User',
            'email' => null,
        ]);
    }
}
