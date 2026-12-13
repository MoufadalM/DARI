<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Complaint extends Model
{
    protected $fillable = ['user_id','title','category','city','region','region_id','city_id','address','description','status','latitude','longitude'];
    public function user() { return $this->belongsTo(User::class); }
    public function images() { return $this->hasMany(ComplaintImage::class); }
    public function regionRecord() { return $this->belongsTo(Region::class, 'region_id'); }
    public function cityRecord() { return $this->belongsTo(City::class, 'city_id'); }
}
