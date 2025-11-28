<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'page_id', 'section_name', 'slug', 'order', 'section_type', 'is_listable'];

    protected $casts = [
        'is_listable' => 'boolean',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function fields()
    {
        return $this->hasMany(PageSectionField::class);
    }

    public function items()
    {
        return $this->hasMany(PageSectionItem::class);
    }

    public function getItemsCountAttribute()
    {
        return $this->items()->count();
    }
}
