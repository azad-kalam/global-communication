<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
//use Spatie\Feed\Feedable;
//use Spatie\Feed\FeedItem;


class VisitorExhibitor extends Model
{
    use HasFactory;
    
    protected $table = 'visitor_exhibitors';
    protected $guarded =['id'];
    //protected $fillable = ['name','email','phone','company_name','company_website','alternate_phone'];

   
   /* public function toFeedItem() : FeedItem
    {
        return FeedItem::create([
            'id' => $this->id,
            'title' => $this->title,
            'summary' => $this->excerpt,
            'updated' => $this->updated_at,
            'link' => route('frontend.blog.single',$this->slug),
            'author' => $this->author,
        ]);
    }

    public static function getAllFeedItems()
    {
        return Blog::all();
    }*/

}
