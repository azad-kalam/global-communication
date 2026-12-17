<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BookStandBookingInterest extends Model
{
    protected $table ='book_stand_booking_interests';
    protected $fillable = ['company_name','location','from_date','to_date','status'];
}
