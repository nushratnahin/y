<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'student_id', 'phone', 
        'department', 'session', 'address'
    ];

    public function issues()
    {
        return $this->hasMany(Issue::class);
    }

    public function hasOverdueBooks()
    {
        return $this->issues()
            ->where('status', 'issued')
            ->where('due_date', '<', now())
            ->exists();
    }

    public function getCurrentIssuesCount()
    {
        return $this->issues()
            ->where('status', 'issued')
            ->count();
    }
}