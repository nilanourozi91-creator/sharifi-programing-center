<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class grade extends Model
{
    protected $fillable = [
        'title',
        'start_Date',
        'end_Date',
        'description',
        'banner_url',
        'teacher_id',
    ];
        public function payment()  {
            return $this->hasMany(studentPayment::class);
        }
        
        public function teacher()  {
            return $this->belongsTo(teacher::class);
        }
}
 