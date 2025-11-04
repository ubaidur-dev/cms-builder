<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageSectionField extends Model
{
    use HasFactory;

    protected $fillable = ['page_section_id', 'field_name', 'field_type', 'default_value'];

    public function section()
    {
        return $this->belongsTo(PageSection::class);
    }

    public function fieldData()
    {
        return $this->hasOne(FieldData::class);
    }
}
