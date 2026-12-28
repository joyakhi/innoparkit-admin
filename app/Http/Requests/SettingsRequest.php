<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class SettingsRequest extends FormRequest {
 public function authorize(): bool { return true; }
 public function rules(): array { return [
  'app_name'=>['required','string','max:255'],'app_description'=>['nullable','string','max:1000'],
  'contact_email'=>['nullable','email'],'website_url'=>['nullable','url'],
  'logo'=>['nullable','image','mimes:png,jpg,jpeg,svg,webp','max:2048'],
  'favicon'=>['nullable','image','mimes:png,ico,svg','max:512'],
 ]; }
}
