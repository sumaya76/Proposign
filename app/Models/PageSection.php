<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    use HasFactory;

    public function fields()
    {
        return $this->hasMany(PageSectionField::class, 'page_section_id', 'id');
    }
}
