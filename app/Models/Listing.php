<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    use HasFactory;

    // protected $fillable = ['title', 'company', 'location', 'website', 'email', 'description', 'tags'];

    public function scopeFilter($query, array $filters) {
        if($filters['tag'] ?? false) {
            $query->where('tags', 'like', '%' . request('tag') . '%');
        }

        if($filters['search'] ?? false) {
            $query->where('title', 'like', '%' . request('search') . '%')
                ->orWhere('description', 'like', '%' . request('search') . '%')
                ->orWhere('tags', 'like', '%' . request('search') . '%');
        }
    }

    // Relationship To User
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship To Company Profile
    public function companyProfile() {
        return $this->belongsTo(Company::class, 'company_id');
    }

    // Relationship To Applications
    public function applications() {
        return $this->hasMany(Application::class);
    }

    public function getLogoUrlAttribute(): ?string {
        if (!$this->logo) {
            return null;
        }

        return str_starts_with($this->logo, 'images/')
            ? asset($this->logo)
            : asset('storage/' . $this->logo);
    }

    public function getDisplayLogoUrlAttribute(): ?string {
        return $this->logo_url ?? $this->companyProfile?->logo_url;
    }
}
