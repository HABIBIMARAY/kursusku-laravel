<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    use Auditable;

    protected $fillable = [
        'participant_id',
        'course_id',
        'status',
    ];

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function auditModule(): string
    {
        return 'Enrollment';
    }

    public function auditLabel(): string
    {
        return ($this->participant?->name ?? 'peserta #'.$this->participant_id)
            .' ke Course '
            .($this->course?->name ?? '#'.$this->course_id);
    }
}
