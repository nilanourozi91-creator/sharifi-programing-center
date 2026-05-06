<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class salary extends Model
{
    protected $fillable = [
        'year',
        'month',
        'day',
        'Amount',
    ];
    
        public function teacher()  {
            return $this->belongsTo(teacher::class);
        }
}
