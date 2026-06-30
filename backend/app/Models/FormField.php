<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    protected $fillable = [
        'form_id', 'external_id', 'label', 'type',
        'sub_type', 'description', 'options', 'parent_id', 'orm_only',
    ];

    protected $casts = ['options' => 'array'];

    public function form()
    {
        return $this->belongsTo(Form::class);
    }
}
