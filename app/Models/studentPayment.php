<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class studentPayment extends Model
{
    protected $fillable = [
        'grade_id',
        'student_id',
        'amount',
    ];
        public function grede()  {
            return $this->belongsTo(grade::class);
        }
        
        public function student()  {
            return $this->belongsTo(student::class);
        }
}
