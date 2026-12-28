<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PortfolioItem extends Model {
 protected $fillable = ['title','category','description','image','url','sort_order'];
 public function imageUrl(): ?string {
  if (!$this->image) return null;
  return str_starts_with($this->image,'images/') ? asset($this->image) : asset('storage/'.$this->image);
 }
}
