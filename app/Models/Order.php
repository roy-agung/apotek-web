<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
       'user_id', 'medicines','name_customer','total_price',
    ];

    //migration tidak bisa membaca tipe data array, jd array di migration(json).agar nantinya bentuki medicines tetap berupa array (stire/get) jd harus dipastikan dengan $casts
    protected $casts = [
        'medicines' => 'array'
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}

}