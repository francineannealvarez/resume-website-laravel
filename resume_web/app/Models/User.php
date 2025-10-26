<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    // --- Relationships ---

    // Latest resume (for displaying the most recent version)
    public function latestResume()
    {
        return $this->hasOne(Resume::class, 'user_id', 'user_id')->latestOfMany('resume_id');
    }

    // All resumes (versioned)
    public function resumes()
    {
        return $this->hasMany(Resume::class, 'user_id', 'user_id');
    }

    public function skills()
    {
        return $this->hasMany(Skill::class, 'user_id', 'user_id');
    }

    public function experiences()
    {
        return $this->hasMany(Experience::class, 'user_id', 'user_id');
    }

    public function education()
    {
        return $this->hasMany(Education::class, 'user_id', 'user_id');
    }

    public function activities()
    {
        return $this->hasMany(Activity::class, 'user_id', 'user_id');
    }
}
