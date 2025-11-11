<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'gender', 
        'profile_image', 'additional_file', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function customFields(): HasMany
    {
        return $this->hasMany(ContactCustomField::class);
    }

    public function getCustomFieldValue($fieldName)
    {
        $customField = $this->customFields()
            ->whereHas('customField', function($query) use ($fieldName) {
                $query->where('field_name', $fieldName);
            })
            ->first();
            
        return $customField ? $customField->field_value : null;
    }

    public function mergedContacts(): HasMany
    {
        return $this->hasMany(MergedContact::class, 'master_contact_id');
    }

    public function wasMerged(): bool
    {
        return MergedContact::where('merged_contact_id', $this->id)->exists();
    }

    public function getProfileImageUrlAttribute()
    {
        return $this->profile_image ? asset('storage/' . $this->profile_image) : asset('images/default-avatar.png');
    }

    public function getAdditionalFileUrlAttribute()
    {
        return $this->additional_file ? asset('storage/' . $this->additional_file) : null;
    }
}