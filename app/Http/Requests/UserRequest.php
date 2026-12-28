<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
class UserRequest extends FormRequest {
 public function authorize(): bool { return true; }
 public function rules(): array {
  $id = $this->route('user')?->id;
  return [
   'name'=>['required','string','max:255'],
   'email'=>['required','email','max:255',Rule::unique('users','email')->ignore($id)],
   'password'=>[$id?'nullable':'required','confirmed',Password::min(8)],
   'roles'=>['array'],'roles.*'=>['string','exists:roles,name'],
   'is_active'=>['boolean'],
  ];
 }
}
