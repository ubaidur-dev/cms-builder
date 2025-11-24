<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class FieldData extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = ['page_section_field_id', 'value', 'item_id'];

    public function field()
    {
        return $this->belongsTo(PageSectionField::class, 'page_section_field_id');
    }

    public function item()
    {
        return $this->belongsTo(PageSectionItem::class, 'item_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('section-items')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
    }
}
