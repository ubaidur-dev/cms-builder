<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'is_cms', 'icon'];

    public function sections()
    {
        return $this->hasMany(PageSection::class);
    }

    public function scopeCms($query)
    {
        return $query->where('is_cms', 1);
    }

    public function scopeModule($query)
    {
        return $query->where('is_cms', 0);
    }
}
