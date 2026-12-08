<?php
require dirname(__DIR__) . '/private/lib/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') jen_json(['error' => 'Method not allowed'], 405);

$url = cfg('PAYAE_URL');
if (!$url) jen_json(['error' => 'Payment is not configured yet.'], 500);

$d = json_decode(file_get_contents('php://input'), true); if (!is_array($d)) $d = [];
$clean = function ($v, $max = 100) { return substr(trim(preg_replace('/[&=\r\n]+/', ' ', (string)($v ?? ''))), 0, $max); };

$f = [];
if (strlen($clean($d['name'] ?? '')) < 2) $f['name'] = 'Please enter your full name';
if (!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/', $clean($d['email'] ?? ''))) $f['email'] = 'Please enter a valid email';
if (strlen(preg_replace('/\D/', '', $clean($d['phone'] ?? ''))) < 8) $f['phone'] = 'Please enter a valid phone number';
if (strlen($clean($d['address'] ?? '')) < 3) $f['address'] = 'Please enter your address';
if (strlen($clean($d['area'] ?? '')) < 2) $f['area'] = 'Please enter your area';
if ($clean($d['emirate'] ?? '') === '') $f['emirate'] = 'Please select your emirate';
if ($f) jen_json(['error' => 'Please check your details.', 'fields' => $f], 400);

$orderId = 'JEN-' . date('ymd') . '-'; $abc = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
for ($i = 0; $i < 6; $i++) $orderId .= $abc[random_int(0, 35)];
$order = ['id' => $orderId, 'ts' => (int)round(microtime(true) * 1000), 'done' => false,
  'name' => $clean($d['name']), 'email' => $clean($d['email'], 80), 'phone' => $clean($d['phone'], 20),
  'address' => $clean($d['address'], 150), 'city' => $clean($d['area'], 50), 'state' => $clean($d['emirate'], 50),
  'src' => $clean($d['src'] ?? '', 30)];
$ok = jen_pending_update(function (&$list) use ($order) { array_unshift($list, $order); return true; });
if (!$ok) jen_json(['error' => 'Could not save your order. Please try again.'], 500);

// Remember this order in the customer's browser so we can match them when they come back from paying
$https = (($_SERVER['HTTPS'] ?? '') && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
setcookie('jen_order', $orderId . '.' . jen_sign('pending', $orderId), ['expires' => time() + 3 * 86400, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
// Answer the browser first so the customer is redirected at once, then send the two "order received" emails
$body = json_encode(['orderId' => $orderId, 'url' => $url]);
ignore_user_abort(true);
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store'); header('Content-Length: ' . strlen($body)); header('Connection: close');
echo $body;
if (function_exists('fastcgi_finish_request')) { fastcgi_finish_request(); } else { @ob_end_flush(); @flush(); }
jen_send_received_customer($order);
jen_send_received_owner($order);
