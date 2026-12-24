<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subject_code',
        'department_id',
        'book_group_id',
        'semester',
        'publisher',
        'format',
        'cover_path',
        'pdf_path',
        'is_published',
        'reason',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'semester' => 'integer',
    ];

    public function pages(): HasMany
    {
        return $this->hasMany(BookPage::class)->orderBy('page_number');
    }

    public function bookGroup(): BelongsTo
    {
        return $this->belongsTo(BookGroup::class);
    }

    public function chapters(): HasMany
    {
        return $this->hasMany(BookChapter::class)->orderBy('chapter_number');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function publisherLabel(): string
    {
        return match ($this->publisher) {
            'haq' => 'হক পাবলিকেশন',
            'technical' => 'টেকনিক্যাল পাবলিকেশন',
            'others' => 'অন্যান্য',
            default => $this->publisher,
        };
    }
}
