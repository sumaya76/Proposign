<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_id',
        'amount',
        'currency',
        'payment_status',
        'payment_method',
        'order_id'
    ];

    protected $appends = ['user', 'plan', 'user_plan'];

    public function getUserAttribute()
    {
        return User::where('id', $this->user_id)->first();
    }
    public function getPlanAttribute()
    {
        return Plan::where('id', $this->plan_id)->first();
    }
    public function getUserPlanAttribute()
    {
        return UserPlan::where('id', $this->plan_id)->first();
    }
}
