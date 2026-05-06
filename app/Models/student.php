<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student extends Model
{
     protected $fillable = [
        'lastName',
        'img_url',
        'Card_id',
        'phoneNumber',
        'user_id',
    ];
    public function user(){
            return $this->belongsTo(User::class);
        }

        public function payment()  {
            return $this->hasMany(studentPayment::class);
        }
}
