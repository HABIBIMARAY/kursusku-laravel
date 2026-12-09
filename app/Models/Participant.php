<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Participant extends Model
{
    use Auditable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'photo',
    ];

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }

    // $participant->photo_url -> URL foto, atau null kalau belum ada foto
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::url($this->photo) : null;
    }

    public function auditModule(): string
    {
        return 'Participant';
    }

    public function auditLabel(): string
    {
        return $this->name ?? '';
    }
}
