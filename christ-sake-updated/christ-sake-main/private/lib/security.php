<?php
// Signing secret for result links and the order cookie. Generated automatically on first use and kept in private/data (blocked from the web). No key to enter.
function jen_secret() {
  static $s = null; if ($s) return $s;
  $f = __DIR__ . '/../data/secret.key';
  $s = @trim((string)@file_get_contents($f));
  if (strlen($s) < 32) { $s = bin2hex(random_bytes(32)); @file_put_contents($f, $s, LOCK_EX); }
  return $s;
}
function jen_sign($status, $orderId) { return substr(hash_hmac('sha256', $status . '|' . $orderId, jen_secret()), 0, 32); }
