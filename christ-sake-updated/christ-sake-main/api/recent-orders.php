<?php
// Latest PAID orders for the popup: emirate + time only (no personal data).
require dirname(__DIR__) . '/private/lib/bootstrap.php';
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
$maxAge = ((float)cfg('POPUP_MAX_AGE_DAYS', 30)) * 86400000;
$from = cfg('POPUP_SHOW_FROM') ? strtotime(cfg('POPUP_SHOW_FROM')) * 1000 : 0;   // set when going live to hide test orders
$now = (int)round(microtime(true) * 1000); $out = [];
foreach (jen_recent_orders() as $o) {
  if (($o['ts'] ?? 0) >= $from && $now - $o['ts'] <= $maxAge) $out[] = ['emirate' => $o['emirate'] ?: 'the UAE', 'ts' => $o['ts']];
  if (count($out) >= 5) break;
}
echo json_encode(['orders' => $out, 'now' => $now]);
