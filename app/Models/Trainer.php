<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Trainer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'job_title',
        'bio',
        'credentials',
        'specializations',
        'experience_years',
        'image',
        'is_visible',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'credentials' => 'array',
            'specializations' => 'array',
            'experience_years' => 'integer',
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Trainer $trainer) {
            if (empty($trainer->slug)) {
                $trainer->slug = Str::slug($trainer->name);
            }
        });
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true)->orderBy('sort_order')->orderBy('id');
    }
}
