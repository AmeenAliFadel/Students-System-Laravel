<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * StudentCard model
 */
class StudentCard extends Model
{
    use HasFactory;

    protected $fillable = ['card_number', 'issue_date', 'student_id'];

    /**
     * Inverse of One-to-One: StudentCard belongs to Student
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
