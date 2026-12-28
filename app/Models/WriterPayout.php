<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WriterPayout extends Model {
 protected $fillable=['user_id','amount','status','note','paid_at'];
 protected function casts(): array { return ['paid_at'=>'datetime','amount'=>'decimal:2']; }
 public function user() { return $this->belongsTo(User::class); }
}
