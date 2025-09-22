<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;
   
    //  public $table = 'medicines';  //ditambahkan jika nama migration tidak singkron dengan nama model
    protected $fillable = [
        'type','name','price','stock'
    ];
}
