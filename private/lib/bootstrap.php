<?php
date_default_timezone_set('Asia/Dubai');
$GLOBALS['JEN_CFG'] = require __DIR__ . '/../config.php';
function cfg($k, $d = '') { $e = getenv($k); if ($e !== false && $e !== '') return $e; return $GLOBALS['JEN_CFG'][$k] ?? $d; }
const JEN_AMOUNT = '55.00';
const JEN_CURRENCY = 'AED';
const JEN_PRODUCT = 'DIY Pipe Cleaner Christmas Tree Making Workshop';
const JEN_WHATSAPP = '971541552674';
function esc($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function jen_base() {
  $host = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? 'jenorastudio.com';
  $local = preg_match('/^(localhost|127\.)/', $host);
  return ($local ? 'http' : 'https') . '://' . $host;
}
// Public address of the folder this site lives in, e.g. https://jenorastudio.com/workshops/christmas-workshop
function jen_app_url() {
  $dir = rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/api/x.php'))), '/');
  return jen_base() . ($dir === '.' ? '' : $dir);
}
function jen_json($data, $code = 200) {
  http_response_code($code); header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
  echo json_encode($data); exit;
}
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/store.php';
require_once __DIR__ . '/mail.php';
