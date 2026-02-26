<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    public function items()
    {
        return $this->hasMany(PlanItem::class, 'plan_id', 'id')->orderBy('status', 'desc');
    }
}
