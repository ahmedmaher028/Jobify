<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'website',
        'location',
        'industry',
        'description',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo) {
            return null;
        }

        return str_starts_with($this->logo, 'images/')
            ? asset($this->logo)
            : asset('storage/' . $this->logo);
    }
}
