<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    public function sections()
    {
        return $this->hasMany(PageSection::class, 'page_id', 'id')->with('fields');
    }

    public function page_model() {
        $section = new \stdClass();

        // --- Home start
        $section->home = [];

        $section->home[0] = new \stdClass();
        $section->home[0]->title = 'text';
        $section->home[0]->button_link = 'link';

        $section->home[1] = new \stdClass();
        $section->home[1]->title = 'text';
        $section->home[1]->sub_title = 'text';
        // --- Home end

        return $section->{$this->slug} ?? null;
    }

}
