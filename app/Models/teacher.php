<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class teacher extends Model
{
    protected $fillable = [
        'bio',
        'lastName',
        'phoneNumber',
        'degree',
        'teacher_id',
    ];
     public function user()  {
            return $this->belongsTo(user::class);
        }
        public function grade()  {
            return $this->hasMany(grade::class);
        }
         public function salaries()  {
            return $this->hasMany(salary::class);
        }
}
