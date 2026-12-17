<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Countdown extends Model
{
    use HasFactory;
    
    protected $table = 'countdowns';
    protected $fillable = ['title','expire_date','status'];
}
