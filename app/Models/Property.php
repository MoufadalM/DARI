<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Property extends Model
{
    protected $fillable = ['user_id','title','type','transaction','city','region','city_id','region_id','address','price','area','bedrooms','bathrooms','description','image','status','latitude','longitude'];
    public function user() { return $this->belongsTo(User::class); }
    public function images() { return $this->hasMany(PropertyImage::class)->orderBy('position'); }
    public function regionRecord() { return $this->belongsTo(Region::class, 'region_id'); }
    public function cityRecord() { return $this->belongsTo(City::class, 'city_id'); }
    public function conversations(): HasMany { return $this->hasMany(Conversation::class); }
    public function favoritedBy(): BelongsToMany { return $this->belongsToMany(User::class, 'property_favorites')->withTimestamps(); }
}
