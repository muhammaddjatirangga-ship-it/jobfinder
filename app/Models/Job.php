<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    protected $fillable = [
        'admin_id',
        'title',
        'company',
        'location',
        'salary',
        'type',
        'category',
        'description',
    ];

    public const CATEGORIES = [
        'teknik' => 'Teknik',
        'it' => 'IT & Software',
        'kesehatan' => 'Kesehatan',
        'pendidikan' => 'Pendidikan',
        'keuangan' => 'Keuangan',
        'desainkreatif' => 'Desain Kreatif',
    ];

    public const TYPES = ['Full Time', 'Part Time', 'Freelance'];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function getCategoryNameAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }
}
