<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PostPhoto extends Model {
 protected $fillable=['post_id','media_id','path','caption','sort_order'];
 public function post() { return $this->belongsTo(Post::class); }
 public function media() { return $this->belongsTo(Media::class); }
 public function url(): string {
  return str_starts_with($this->path,'images/')||str_starts_with($this->path,'http')
   ? (str_starts_with($this->path,'http')?$this->path:asset($this->path))
   : asset('storage/'.$this->path);
 }
}
