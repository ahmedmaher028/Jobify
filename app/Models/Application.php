<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending' => 'Pending',
        'reviewed' => 'Reviewed',
        'interview' => 'Interview',
        'offered' => 'Offered',
        'rejected' => 'Rejected',
    ];

    protected $fillable = [
        'listing_id',
        'user_id',
        'cv_path',
        'cover_letter',
        'status',
    ];

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getCvUrlAttribute(): ?string
    {
        if (!$this->cv_path) {
            return null;
        }

        return asset('storage/' . $this->cv_path);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }
}
