<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    protected $table = 'resumes';
    protected $primaryKey = 'resume_id'; // versioned PK
    public $incrementing = true;          // resume_id is SERIAL
    public $timestamps = false;           // created_at is optional

    protected $fillable = [
        'user_id',
        'fullname',
        'job_title',
        'summary',
        'address',
        'phone',
        'email',
        'linkedin',
        'github',
        'profile_pic',
    ];

    // Relationship to user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function skills()
    {
        return $this->hasMany(Skill::class, 'resume_id', 'resume_id');
    }

    public function experiences()
    {
        return $this->hasMany(Experience::class, 'resume_id', 'resume_id');
    }

    public function education()
    {
        return $this->hasMany(Education::class, 'resume_id', 'resume_id');
    }

    public function activities()
    {
        return $this->hasMany(Activity::class, 'resume_id', 'resume_id');
    }
}

