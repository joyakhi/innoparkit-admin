<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WriterApplication extends Model {
 protected $fillable=['name','email','bio','expertise','sample_link','sample_text',
  'social_links','status','review_note','user_id'];
 public function user() { return $this->belongsTo(User::class); }
}
