<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Comment extends Model {
 protected $fillable=['post_id','parent_id','name','email','body','status','ip'];
 public function post() { return $this->belongsTo(Post::class); }
 public function parent() { return $this->belongsTo(Comment::class,'parent_id'); }
 public function replies() { return $this->hasMany(Comment::class,'parent_id')->orderBy('created_at'); }
 public function scopeApproved($q) { return $q->where('status','approved'); }
}
