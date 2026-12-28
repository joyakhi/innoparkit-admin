<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Support\Theme;
use Illuminate\Http\Request;

class ThemeController extends Controller {
 public function index() {
  abort_unless(auth()->user()->can('theme.view'), 403);
  return view('admin.theme.index', [
   'theme' => Theme::get(),
   'defaults' => Theme::defaults(),
   'fonts' => Theme::FONTS,
   'presets' => Theme::PRESETS,
  ]);
 }

 public function update(Request $request) {
  abort_unless(auth()->user()->can('theme.edit'), 403);
  $hex = ['required','regex:/^#[0-9a-fA-F]{6}$/'];
  $rules = [];
  foreach (Theme::COLOR_KEYS as $key) $rules[$key] = $hex;
  $data = $request->validate(array_merge($rules, [
   'heading_font'  => ['required','in:'.implode(',', Theme::FONTS)],
   'body_font'     => ['required','in:'.implode(',', Theme::FONTS)],
   'border_radius' => ['required','integer','min:0','max:32'],
   'button_style'  => ['required','in:'.implode(',', Theme::BUTTON_STYLES)],
   'header_style'  => ['required','in:'.implode(',', Theme::HEADER_STYLES)],
   'footer_style'  => ['required','in:'.implode(',', Theme::FOOTER_STYLES)],
   'logo_size'     => ['required','integer','min:24','max:72'],
   'shadow_intensity' => ['required','in:'.implode(',', Theme::SHADOWS)],
   'spacing_density'  => ['required','in:'.implode(',', Theme::DENSITIES)],
   'container_width'  => ['required','integer','min:960','max:1600'],
   'animation'        => ['required','in:'.implode(',', Theme::ANIMATIONS)],
  ]));
  Theme::save($data);
  ActivityLog::record('theme.updated', 'Updated site theme');
  return redirect()->route('admin.theme-control.index')->with('success', 'Theme saved. Frontend and admin now use it.');
 }

 public function reset() {
  abort_unless(auth()->user()->can('theme.edit'), 403);
  Theme::reset();
  ActivityLog::record('theme.reset', 'Reset site theme to defaults');
  return redirect()->route('admin.theme-control.index')->with('success', 'Theme reset to the default navy/sky look.');
 }
}
