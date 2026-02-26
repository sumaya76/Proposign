<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class ProposalTeam extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;
    protected $guarded = [];

    protected $appends = ['signature'];

    public function userInfo()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function getSignatureAttribute()
    {
        if($this->type == 2){
            return ProposalSignature::where('proposal_id', $this->proposal_id)->where('user_id', $this->user_id)->first();
        }else{
            return null;
        }
    }

}
