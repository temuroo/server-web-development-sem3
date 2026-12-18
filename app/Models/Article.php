<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'date', 'preview_image', 'full_image', 'shortDesc', 'desc',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function comments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->comments()->where('approved', true);
    }
}
