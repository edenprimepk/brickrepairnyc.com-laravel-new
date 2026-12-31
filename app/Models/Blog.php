<?php

namespace App\Models;

use App\Scopes\SiteScope;
use App\Support\Text;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Blog extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::addGlobalScope(new SiteScope);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
     * Posts are written in the admin panel. Em dashes are taken out when a post
     * is read, so the site never shows one; the stored post is left as written.
     */
    public function getTitleAttribute($value)
    {
        return Text::withoutEmDashes($value);
    }

    public function getBodyAttribute($value)
    {
        return Text::htmlWithoutEmDashes($value);
    }

    public function getMetaTagsAttribute($value)
    {
        return Text::htmlWithoutEmDashes($value);
    }

    public function getImageAltAttribute($value)
    {
        return Text::withoutEmDashes($value);
    }

    public function getImageTitleAttribute($value)
    {
        return Text::withoutEmDashes($value);
    }
}
