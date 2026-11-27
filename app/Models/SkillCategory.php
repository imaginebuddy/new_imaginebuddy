<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillCategory extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function skills()
    {
        return $this->hasMany(Skill::class, 'category_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', '1')->orderBy('sort_order', 'asc');
    }
}
