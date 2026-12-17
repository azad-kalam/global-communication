<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    protected $table = 'languages';
    protected $fillable = ['name','slug','direction','status','default'];
    
    protected static function boot()
    {
        parent::boot();
        view()->composer('*', function ($view) {
            $languages = Language::where('status', 'publish')->get();
            $locale = session('locale', config('app.locale'));

            $view->with([
                'languages' => $languages,
                'locale' => $locale,
                'currentLanguage' => $languages->where('slug', $locale)->first()
            ]);
        });
    }
    
}
