<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomField extends Model
{
    use HasFactory;

    protected $fillable = ['field_name', 'field_type', 'options', 'is_active'];

    protected $casts = [
        'options' => 'array',
        'is_active' => 'boolean'
    ];

    public function contactCustomFields(): HasMany
    {
        return $this->hasMany(ContactCustomField::class);
    }

    public function getFormattedOptionsAttribute()
    {
        if ($this->field_type === 'select' && $this->options) {
            return array_combine($this->options, $this->options);
        }
        return [];
    }
}