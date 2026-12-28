<?php
namespace App\Support;
use App\Models\Setting;

/**
 * Google Maps embed for the Contact page — no API key needed.
 * Admin may paste a full <iframe> embed or just its URL in
 * Settings > Contact; only Google Maps embed URLs are honoured
 * (anything else falls back to the address-based embed, so a bad
 * paste can never inject markup). With no embed saved, the map is
 * built from the contact address: maps?q=<address>&output=embed.
 */
class ContactMap {
 public const DEFAULT_ADDRESS = 'Kishoreganj, Dhaka, Bangladesh';

 public static function address(): string {
  $a = trim((string) Setting::get('contact_address',''));
  return $a !== '' ? $a : self::DEFAULT_ADDRESS;
 }

 public static function enabled(): bool {
  return (string) Setting::get('show_contact_map','1') !== '0';
 }

 public static function embedUrl(): string {
  $custom = self::sanitizeEmbed((string) Setting::get('contact_map_embed',''));
  if ($custom !== null) return $custom;
  return 'https://www.google.com/maps?q='.rawurlencode(self::address()).'&output=embed';
 }

 public static function directionsUrl(): string {
  return 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode(self::address());
 }

 /** Extract + validate a Google Maps embed URL from pasted iframe/URL. */
 public static function sanitizeEmbed(string $raw): ?string {
  $raw = trim(html_entity_decode($raw, ENT_QUOTES, 'UTF-8'));
  if ($raw === '') return null;
  if (preg_match('/<iframe[^>]+src\s*=\s*(["\'])(.*?)\1/i', $raw, $m)) $raw = trim($m[2]);
  $parts = parse_url($raw);
  if (!$parts || ($parts['scheme'] ?? '') !== 'https') return null;
  $host = strtolower($parts['host'] ?? '');
  if (!in_array($host, ['www.google.com','google.com','maps.google.com'], true)) return null;
  $path = $parts['path'] ?? '';
  $query = $parts['query'] ?? '';
  $isEmbed = str_starts_with($path, '/maps/embed')
   || ($path === '/maps' && str_contains($query, 'output=embed'));
  return $isEmbed ? $raw : null;
 }
}
