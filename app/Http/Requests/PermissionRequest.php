<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class PermissionRequest extends FormRequest {
 public function authorize(): bool { return true; }
 public function rules(): array {
  $id = $this->route('permission')?->id;
  return ['name'=>['required','string','max:255','regex:/^[a-z0-9\-]+\.[a-z]+$/',Rule::unique('permissions','name')->ignore($id)]];
 }
}
