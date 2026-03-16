<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id', 'student_id', 'issue_date', 
        'return_date', 'due_date', 'status', 'fine_amount'
    ];

    protected $casts = [
        'issue_date' => 'date',
        'return_date' => 'date',
        'due_date' => 'date',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function calculateFine()
    {
        if ($this->return_date && $this->return_date > $this->due_date) {
            $daysOverdue = $this->return_date->diffInDays($this->due_date);
            $this->fine_amount = $daysOverdue * 10; // 10 tk per day fine
            $this->save();
        }
    }
}