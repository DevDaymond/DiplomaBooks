<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subject_code',
        'department_id',
        'semester',
    ];

    protected $casts = [
        'semester' => 'integer',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function editions(): HasMany
    {
        return $this->hasMany(Book::class)->orderBy('publisher');
    }
}
