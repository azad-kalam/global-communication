<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Admin;

class Participate extends Model
{
    use HasFactory;

    protected $fillable = [
        'participate_heading',
        'participate_title',
        'participate_sub_title',
        'participate_description',
         'participate_image',

        'whyvisit_sub_title',
        'whyvisit_description',
        'admin_id',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}