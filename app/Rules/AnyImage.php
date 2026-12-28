<?php
namespace App\Rules;
use App\Services\ImageUpload;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;
class AnyImage implements ValidationRule {
 public function validate(string $attribute, mixed $value, Closure $fail): void {
  if ($value === null || $value === '') return;
  if (!$value instanceof UploadedFile) { $fail('The :attribute must be an image file.'); return; }
  if ($value->getSize() > ImageUpload::MAX_KB*1024) {
   $fail('The :attribute may not be larger than 20MB.'); return;
  }
  if (!ImageUpload::isAccepted($value)) {
   $fail('The :attribute must be an image (jpg, png, gif, webp, svg, avif, bmp, tiff or heic).');
  }
 }
}
