<?php
// Tiny order store for the popup: only emirate + time (no names). One JSON file, locked while writing.
function jen_store_file() { return cfg('ORDER_STORE_FILE', __DIR__ . '/../data/recent-orders.json'); }

function jen_add_order($id, $emirate) {          // returns 'new' | 'dup' | 'error'
  $f = @fopen(jen_store_file(), 'c+');
  if (!$f) { error_log('order store: cannot open file'); return 'error'; }
  flock($f, LOCK_EX);
  $list = json_decode(stream_get_contents($f), true); if (!is_array($list)) $list = [];
  foreach ($list as $o) if (($o['id'] ?? '') === $id) { flock($f, LOCK_UN); fclose($f); return 'dup'; }
  array_unshift($list, ['id' => $id, 'emirate' => $emirate, 'ts' => (int)round(microtime(true) * 1000)]);
  ftruncate($f, 0); rewind($f); fwrite($f, json_encode(array_slice($list, 0, 50)));
  fflush($f); flock($f, LOCK_UN); fclose($f);
  return 'new';
}
function jen_recent_orders() {
  $list = json_decode(@file_get_contents(jen_store_file()), true);
  return is_array($list) ? $list : [];
}

// Pending orders: details saved when the customer clicks pay, completed when they return from the payment page.
function jen_pending_file() { return cfg('PENDING_STORE_FILE', __DIR__ . '/../data/pending-orders.json'); }
function jen_pending_update($fn) {
  $f = @fopen(jen_pending_file(), 'c+');
  if (!$f) { error_log('pending store: cannot open file'); return null; }
  flock($f, LOCK_EX);
  $list = json_decode(stream_get_contents($f), true); if (!is_array($list)) $list = [];
  $cut = (time() - 7 * 86400) * 1000;
  $list = array_values(array_filter($list, function ($o) use ($cut) { return ($o['ts'] ?? 0) >= $cut; }));
  $res = $fn($list);
  ftruncate($f, 0); rewind($f); fwrite($f, json_encode(array_slice($list, 0, 300)));
  fflush($f); flock($f, LOCK_UN); fclose($f);
  return $res;
}
