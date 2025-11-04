<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldData extends Model
{
    use HasFactory;

    protected $fillable = ['field_id', 'value', 'page_section_field_id'];

    public function field()
    {
        return $this->belongsTo(PageSectionField::class);
    }
}
