<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Reaction extends Model {
 protected $fillable=['post_id','type','visitor_token'];
 public static array $types=['like'=>'👍','love'=>'❤️','wow'=>'😮','haha'=>'😄','sad'=>'😢','angry'=>'😠'];
 public function post() { return $this->belongsTo(Post::class); }
}
