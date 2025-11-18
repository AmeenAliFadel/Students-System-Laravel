<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Student model
 */
class Student extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = ['name', 'email', 'age'];
    protected $casts = [
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
];


    /**
     * One-to-One relation: Student has one StudentCard
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function studentCard()
    {
        return $this->hasOne(StudentCard::class);
    }
}
