<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ComplaintImage extends Model { protected $fillable=['path']; public function complaint(){return $this->belongsTo(Complaint::class);} }
