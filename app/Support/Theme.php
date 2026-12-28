<?php
namespace App\Support;
use App\Models\Setting;

/** Site theme (Admin → Theme). Stored as theme_* settings; every value is
 *  validated on save AND re-validated on read, so a bad DB value can never
 *  break the CSS. Defaults = current navy/sky look. */
class Theme {
 public const FONTS = ['Inter','Poppins','Roboto','Open Sans','Lato','Montserrat',
  'Nunito','Raleway','Work Sans','DM Sans','Manrope','Plus Jakarta Sans',
  'Playfair Display','Merriweather','Hind Siliguri','Noto Sans Bengali'];
 public const BUTTON_STYLES = ['gradient','solid','outline'];
 public const HEADER_STYLES = ['light','dark','primary'];
 public const FOOTER_STYLES = ['dark','light','primary'];
 public const SHADOWS = ['none','soft','medium','strong'];
 public const DENSITIES = ['compact','comfortable','spacious'];
 public const ANIMATIONS = ['on','off'];

 /** Every hex colour key (form, validation and presets share this list). */
 public const COLOR_KEYS = [
  'primary_color','accent_color','gradient_start','gradient_end',
  'bg_light','bg_dark','text_color','muted_text','card_bg','border_color',
  'link_color','link_hover','badge_bg','badge_text',
  'sidebar_bg','sidebar_text','topbar_bg','topbar_text',
  'hero_gradient_start','hero_gradient_end','section_alt_bg',
 ];

 /** 14 one-tap palettes: name + every colour key. */
 public const PRESETS = [
  ['name'=>'Navy / Sky','colors'=>['primary_color'=>'#0284c7','accent_color'=>'#2563eb','gradient_start'=>'#0284c7','gradient_end'=>'#2563eb','bg_light'=>'#f8fafc','bg_dark'=>'#020617','text_color'=>'#0f172a','muted_text'=>'#475569','card_bg'=>'#ffffff','border_color'=>'#e2e8f0','link_color'=>'#0284c7','link_hover'=>'#0369a1','badge_bg'=>'#e0f2fe','badge_text'=>'#0369a1','sidebar_bg'=>'#ffffff','sidebar_text'=>'#0f172a','topbar_bg'=>'#ffffff','topbar_text'=>'#0f172a','hero_gradient_start'=>'#020617','hero_gradient_end'=>'#082f49','section_alt_bg'=>'#f1f7fd']],
  ['name'=>'Emerald','colors'=>['primary_color'=>'#059669','accent_color'=>'#0d9488','gradient_start'=>'#059669','gradient_end'=>'#0d9488','bg_light'=>'#f7fdf9','bg_dark'=>'#022c22','text_color'=>'#0f172a','muted_text'=>'#4b6357','card_bg'=>'#ffffff','border_color'=>'#d3ead9','link_color'=>'#059669','link_hover'=>'#047857','badge_bg'=>'#d1fae5','badge_text'=>'#065f46','sidebar_bg'=>'#ffffff','sidebar_text'=>'#0f172a','topbar_bg'=>'#ffffff','topbar_text'=>'#0f172a','hero_gradient_start'=>'#022c22','hero_gradient_end'=>'#065f46','section_alt_bg'=>'#ecfdf5']],
  ['name'=>'Violet','colors'=>['primary_color'=>'#7c3aed','accent_color'=>'#db2777','gradient_start'=>'#7c3aed','gradient_end'=>'#db2777','bg_light'=>'#faf8ff','bg_dark'=>'#1e1033','text_color'=>'#1e1b2e','muted_text'=>'#5b5470','card_bg'=>'#ffffff','border_color'=>'#e6ddf7','link_color'=>'#7c3aed','link_hover'=>'#6d28d9','badge_bg'=>'#ede9fe','badge_text'=>'#5b21b6','sidebar_bg'=>'#ffffff','sidebar_text'=>'#1e1b2e','topbar_bg'=>'#ffffff','topbar_text'=>'#1e1b2e','hero_gradient_start'=>'#1e1033','hero_gradient_end'=>'#4c1d95','section_alt_bg'=>'#f3efff']],
  ['name'=>'Sunset','colors'=>['primary_color'=>'#ea580c','accent_color'=>'#dc2626','gradient_start'=>'#f59e0b','gradient_end'=>'#dc2626','bg_light'=>'#fffaf5','bg_dark'=>'#2a1207','text_color'=>'#292524','muted_text'=>'#6b5d54','card_bg'=>'#ffffff','border_color'=>'#f3e2d3','link_color'=>'#ea580c','link_hover'=>'#c2410c','badge_bg'=>'#ffedd5','badge_text'=>'#9a3412','sidebar_bg'=>'#ffffff','sidebar_text'=>'#292524','topbar_bg'=>'#ffffff','topbar_text'=>'#292524','hero_gradient_start'=>'#2a1207','hero_gradient_end'=>'#9a3412','section_alt_bg'=>'#fff4e8']],
  ['name'=>'Rose','colors'=>['primary_color'=>'#e11d48','accent_color'=>'#9333ea','gradient_start'=>'#e11d48','gradient_end'=>'#9333ea','bg_light'=>'#fff7f9','bg_dark'=>'#2b0a14','text_color'=>'#1f2937','muted_text'=>'#6d5a63','card_bg'=>'#ffffff','border_color'=>'#f6dbe2','link_color'=>'#e11d48','link_hover'=>'#be123c','badge_bg'=>'#ffe4e6','badge_text'=>'#9f1239','sidebar_bg'=>'#ffffff','sidebar_text'=>'#1f2937','topbar_bg'=>'#ffffff','topbar_text'=>'#1f2937','hero_gradient_start'=>'#2b0a14','hero_gradient_end'=>'#881337','section_alt_bg'=>'#fff0f3']],
  ['name'=>'Slate Mono','colors'=>['primary_color'=>'#334155','accent_color'=>'#64748b','gradient_start'=>'#334155','gradient_end'=>'#64748b','bg_light'=>'#f8fafc','bg_dark'=>'#0f172a','text_color'=>'#0f172a','muted_text'=>'#64748b','card_bg'=>'#ffffff','border_color'=>'#e2e8f0','link_color'=>'#334155','link_hover'=>'#1e293b','badge_bg'=>'#e2e8f0','badge_text'=>'#334155','sidebar_bg'=>'#0f172a','sidebar_text'=>'#f1f5f9','topbar_bg'=>'#ffffff','topbar_text'=>'#0f172a','hero_gradient_start'=>'#0f172a','hero_gradient_end'=>'#334155','section_alt_bg'=>'#f1f5f9']],
  ['name'=>'Ocean Teal','colors'=>['primary_color'=>'#0891b2','accent_color'=>'#06b6d4','gradient_start'=>'#0e7490','gradient_end'=>'#22d3ee','bg_light'=>'#f5fcfe','bg_dark'=>'#04202b','text_color'=>'#0b2530','muted_text'=>'#4d6a74','card_bg'=>'#ffffff','border_color'=>'#d2ecf3','link_color'=>'#0891b2','link_hover'=>'#0e7490','badge_bg'=>'#cffafe','badge_text'=>'#155e75','sidebar_bg'=>'#ffffff','sidebar_text'=>'#0b2530','topbar_bg'=>'#ffffff','topbar_text'=>'#0b2530','hero_gradient_start'=>'#04202b','hero_gradient_end'=>'#155e75','section_alt_bg'=>'#ecfeff']],
  ['name'=>'Royal Gold','colors'=>['primary_color'=>'#b45309','accent_color'=>'#d97706','gradient_start'=>'#92400e','gradient_end'=>'#f59e0b','bg_light'=>'#fffdf5','bg_dark'=>'#1c1408','text_color'=>'#292019','muted_text'=>'#6f6250','card_bg'=>'#ffffff','border_color'=>'#efe3cb','link_color'=>'#b45309','link_hover'=>'#92400e','badge_bg'=>'#fef3c7','badge_text'=>'#92400e','sidebar_bg'=>'#1c1408','sidebar_text'=>'#fef3c7','topbar_bg'=>'#ffffff','topbar_text'=>'#292019','hero_gradient_start'=>'#1c1408','hero_gradient_end'=>'#78350f','section_alt_bg'=>'#fffbeb']],
  ['name'=>'Forest','colors'=>['primary_color'=>'#15803d','accent_color'=>'#65a30d','gradient_start'=>'#166534','gradient_end'=>'#84cc16','bg_light'=>'#f7fdf5','bg_dark'=>'#0a2412','text_color'=>'#14261a','muted_text'=>'#52665a','card_bg'=>'#ffffff','border_color'=>'#d8ecd9','link_color'=>'#15803d','link_hover'=>'#166534','badge_bg'=>'#dcfce7','badge_text'=>'#166534','sidebar_bg'=>'#0a2412','sidebar_text'=>'#dcfce7','topbar_bg'=>'#ffffff','topbar_text'=>'#14261a','hero_gradient_start'=>'#0a2412','hero_gradient_end'=>'#166534','section_alt_bg'=>'#f0fdf4']],
  ['name'=>'Indigo Night','colors'=>['primary_color'=>'#4f46e5','accent_color'=>'#06b6d4','gradient_start'=>'#4338ca','gradient_end'=>'#0891b2','bg_light'=>'#f6f7ff','bg_dark'=>'#0a0a2e','text_color'=>'#171736','muted_text'=>'#565678','card_bg'=>'#ffffff','border_color'=>'#dde0f5','link_color'=>'#4f46e5','link_hover'=>'#4338ca','badge_bg'=>'#e0e7ff','badge_text'=>'#3730a3','sidebar_bg'=>'#0a0a2e','sidebar_text'=>'#e0e7ff','topbar_bg'=>'#ffffff','topbar_text'=>'#171736','hero_gradient_start'=>'#0a0a2e','hero_gradient_end'=>'#312e81','section_alt_bg'=>'#eef2ff']],
  ['name'=>'Coral Pop','colors'=>['primary_color'=>'#f43f5e','accent_color'=>'#fb923c','gradient_start'=>'#fb7185','gradient_end'=>'#f97316','bg_light'=>'#fff9f7','bg_dark'=>'#2b0f14','text_color'=>'#2d1a1e','muted_text'=>'#755c60','card_bg'=>'#ffffff','border_color'=>'#f7dedd','link_color'=>'#e11d48','link_hover'=>'#be123c','badge_bg'=>'#ffe4e6','badge_text'=>'#9f1239','sidebar_bg'=>'#ffffff','sidebar_text'=>'#2d1a1e','topbar_bg'=>'#ffffff','topbar_text'=>'#2d1a1e','hero_gradient_start'=>'#2b0f14','hero_gradient_end'=>'#9f1239','section_alt_bg'=>'#fff5f2']],
  ['name'=>'Sky Fresh','colors'=>['primary_color'=>'#0ea5e9','accent_color'=>'#38bdf8','gradient_start'=>'#38bdf8','gradient_end'=>'#818cf8','bg_light'=>'#f4fbff','bg_dark'=>'#082f49','text_color'=>'#0c2a3d','muted_text'=>'#4f7085','card_bg'=>'#ffffff','border_color'=>'#d6edfa','link_color'=>'#0284c7','link_hover'=>'#0369a1','badge_bg'=>'#e0f2fe','badge_text'=>'#075985','sidebar_bg'=>'#ffffff','sidebar_text'=>'#0c2a3d','topbar_bg'=>'#ffffff','topbar_text'=>'#0c2a3d','hero_gradient_start'=>'#082f49','hero_gradient_end'=>'#0369a1','section_alt_bg'=>'#f0f9ff']],
  ['name'=>'Charcoal Red','colors'=>['primary_color'=>'#dc2626','accent_color'=>'#7f1d1d','gradient_start'=>'#ef4444','gradient_end'=>'#991b1b','bg_light'=>'#fafafa','bg_dark'=>'#111111','text_color'=>'#1c1c1c','muted_text'=>'#666666','card_bg'=>'#ffffff','border_color'=>'#e5e5e5','link_color'=>'#dc2626','link_hover'=>'#b91c1c','badge_bg'=>'#fee2e2','badge_text'=>'#991b1b','sidebar_bg'=>'#111111','sidebar_text'=>'#f5f5f5','topbar_bg'=>'#111111','topbar_text'=>'#f5f5f5','hero_gradient_start'=>'#111111','hero_gradient_end'=>'#450a0a','section_alt_bg'=>'#f5f5f5']],
  ['name'=>'Lavender Soft','colors'=>['primary_color'=>'#8b5cf6','accent_color'=>'#ec4899','gradient_start'=>'#a78bfa','gradient_end'=>'#f472b6','bg_light'=>'#fbf9ff','bg_dark'=>'#241433','text_color'=>'#2a2138','muted_text'=>'#6d6280','card_bg'=>'#ffffff','border_color'=>'#e9e2f8','link_color'=>'#7c3aed','link_hover'=>'#6d28d9','badge_bg'=>'#f3e8ff','badge_text'=>'#6b21a8','sidebar_bg'=>'#ffffff','sidebar_text'=>'#2a2138','topbar_bg'=>'#ffffff','topbar_text'=>'#2a2138','hero_gradient_start'=>'#241433','hero_gradient_end'=>'#581c87','section_alt_bg'=>'#faf5ff']],
 ];

 public static function defaults(): array {
  return [
   'primary_color' => '#0284c7',   // sky-600
   'accent_color'  => '#2563eb',   // blue-600 (gradient end)
   'gradient_start'=> '#0284c7',
   'gradient_end'  => '#2563eb',
   'bg_light'      => '#f8fafc',
   'bg_dark'       => '#020617',   // navy-950
   'text_color'    => '#0f172a',   // slate-900
   'muted_text'    => '#475569',
   'card_bg'       => '#ffffff',
   'border_color'  => '#e2e8f0',
   'link_color'    => '#0284c7',
   'link_hover'    => '#0369a1',
   'badge_bg'      => '#e0f2fe',
   'badge_text'    => '#0369a1',
   'sidebar_bg'    => '#ffffff',
   'sidebar_text'  => '#0f172a',
   'topbar_bg'     => '#ffffff',
   'topbar_text'   => '#0f172a',
   'hero_gradient_start' => '#020617',
   'hero_gradient_end'   => '#082f49',
   'section_alt_bg'=> '#f1f7fd',
   'heading_font'  => 'Inter',
   'body_font'     => 'Inter',
   'border_radius' => '12',
   'button_style'  => 'gradient',
   'header_style'  => 'light',
   'footer_style'  => 'dark',
   'logo_size'     => '36',
   'shadow_intensity' => 'soft',
   'spacing_density'  => 'comfortable',
   'container_width'  => '1280',
   'animation'        => 'on',
  ];
 }

 public static function get(): array {
  $out = [];
  foreach (self::defaults() as $key => $default) {
   $value = Setting::get('theme_'.$key, $default);
   $out[$key] = self::valid($key, $value) ? (string) $value : $default;
  }
  return $out;
 }

 public static function valid(string $key, $value): bool {
  if (!is_string($value) && !is_numeric($value)) return false;
  $value = (string) $value;
  if (in_array($key, self::COLOR_KEYS, true)) {
   return (bool) preg_match('/^#[0-9a-fA-F]{6}$/', $value);
  }
  return match ($key) {
   'heading_font','body_font' => in_array($value, self::FONTS, true),
   'border_radius' => is_numeric($value) && (int) $value >= 0 && (int) $value <= 32,
   'logo_size'     => is_numeric($value) && (int) $value >= 24 && (int) $value <= 72,
   'container_width' => is_numeric($value) && (int) $value >= 960 && (int) $value <= 1600,
   'button_style'  => in_array($value, self::BUTTON_STYLES, true),
   'header_style'  => in_array($value, self::HEADER_STYLES, true),
   'footer_style'  => in_array($value, self::FOOTER_STYLES, true),
   'shadow_intensity' => in_array($value, self::SHADOWS, true),
   'spacing_density'  => in_array($value, self::DENSITIES, true),
   'animation'        => in_array($value, self::ANIMATIONS, true),
   default => false,
  };
 }

 public static function save(array $values): void {
  foreach (self::defaults() as $key => $default) {
   if (array_key_exists($key, $values) && self::valid($key, $values[$key])) {
    Setting::set('theme_'.$key, (string) $values[$key]);
   }
  }
 }

 public static function reset(): void {
  foreach (self::defaults() as $key => $default) Setting::set('theme_'.$key, $default);
 }

 /** Box-shadow CSS for the chosen intensity. */
 public static function shadowCss(array $t): string {
  return match ($t['shadow_intensity'] ?? 'soft') {
   'none'   => 'none',
   'medium' => '0 14px 34px -14px rgba(2,6,23,.35)',
   'strong' => '0 26px 52px -18px rgba(2,6,23,.5)',
   default  => '0 6px 24px -14px rgba(2,6,23,.18)',
  };
 }

 /** Section vertical padding for the chosen density. */
 public static function densityPad(array $t): string {
  return match ($t['spacing_density'] ?? 'comfortable') {
   'compact'  => '2.8rem',
   'spacious' => '6rem',
   default    => '4.5rem',
  };
 }

 /** Google Fonts stylesheet URL for the two chosen families. */
 public static function fontsUrl(array $t): string {
  $families = array_unique([$t['heading_font'], $t['body_font']]);
  $parts = array_map(fn ($f) => 'family='.str_replace(' ', '+', $f).':wght@400;500;600;700;800', $families);
  return 'https://fonts.googleapis.com/css2?'.implode('&', $parts).'&display=swap';
 }
}
