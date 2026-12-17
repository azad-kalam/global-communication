<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
class BookStandEnquiryForm extends Model
{
    protected $table = 'book_stand_enquiry_forms';

    protected $fillable = [
        'booking',
        'first_name',
        'last_name',
        'email',
        'phone',
        'company_name',
        'job_title',
        'product_category',
        'others',
        'country',
        'agreement'
    ];
}