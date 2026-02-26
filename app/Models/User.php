<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'uid',
        'email',
        'mobile_number',
        'role_id',
        'status',
        'password',
        'access_token',
        'token_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $appends = ['full_name', 'role_name', 'avatar_url', 'video_content', 'total_views', 'total_likes'];


    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getRoleNameAttribute()
    {
        return $this->roles->pluck('name')->first();
    }

    public function getAvatarUrlAttribute()
    {
        return getAvatar($this->id);
    }

    public function getVideoContentAttribute()
    {
        if($this->user_info != null && $this->user_info->youtube_id != null){
            // $youtubeController = new \App\Http\Controllers\YoutubeController();
            $new_class = new \stdClass();
            // $new_class->yt = $youtubeController->insideVideoData($this->user_info->youtube_id);
            $new_class->content = Content::where('youtube_id', $this->user_info->youtube_id)->first();

            return $new_class;
        }else{
            return null;
        }
    }

    public function getTotalViewsAttribute()
    {
        $contents = Content::where('user_id', $this->id)->get();
        return $contents->sum('views');
    }

    public function getTotalLikesAttribute()
    {
        $contents = Content::where('user_id', $this->id)->get();
        return $contents->sum('likes');
    }

    public function user_otp()
    {
        return $this->hasOne(UserOtp::class, 'user_id', 'id')->where('status', 0)->latest();
    }

    public function user_info()
    {
        return $this->hasOne(UserInfo::class, 'user_id', 'id');
    }

    public function user_plans()
    {
        return $this->hasMany(UserPlan::class, 'user_id', 'id');
    }

}
