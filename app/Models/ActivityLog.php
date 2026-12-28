<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ActivityLog extends Model {
 protected $fillable = ['user_id','action','subject_type','subject_id','description','ip_address'];
 public function user() { return $this->belongsTo(User::class); }
 public static function record(string $action, string $description, $subject = null): void {
  static::create(['user_id'=>auth()->id(),'action'=>$action,'description'=>$description,
   'subject_type'=>$subject ? get_class($subject) : null,'subject_id'=>$subject?->id,
   'ip_address'=>request()?->ip()]);
 }
}
