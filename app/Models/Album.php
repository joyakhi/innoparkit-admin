<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Album extends Model { protected $fillable=['name','slug','description','gallery_category_id'];
 public function category(){return $this->belongsTo(GalleryCategory::class,'gallery_category_id');}
 public function media(){return $this->hasMany(Media::class);} }
