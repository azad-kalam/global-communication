<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Admin;

class YoutubeLink extends Model
{
    use HasFactory;
    protected $fillable = [
        'youtube_heading',
        'youtube_title',
        'youtube_description',
        'youtube_link',
        'admin_id',
    ];
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
