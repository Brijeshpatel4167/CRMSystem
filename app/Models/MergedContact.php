<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MergedContact extends Model
{
    use HasFactory;

    protected $fillable = ['master_contact_id', 'merged_contact_id', 'merge_data'];

    protected $casts = [
        'merge_data' => 'array'
    ];

    public function masterContact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'master_contact_id');
    }

    public function mergedContact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'merged_contact_id');
    }
}
