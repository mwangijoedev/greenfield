<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'capacity',
        'instructor',
    ];

    protected $casts = [
        'capacity' => 'integer',
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'registrations')
                    ->withTimestamps();
    }

    public function isFull(): bool
    {
        return $this->registrations()->count() >= $this->capacity;
    }

    public function spotsRemaining(): int
    {
        return max(0, $this->capacity - $this->registrations()->count());
    }
}