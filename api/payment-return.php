<?php
// Set this address as the "redirect / return URL after payment" of the payae link:
//   https://YOURDOMAIN/<folder>/api/payment-return.php
require dirname(__DIR__) . '/private/lib/bootstrap.php';

function jen_back($status, $orderId = '') {
  header('Location: ' . jen_app_url() . '/api/order-result.php?' . http_build_query(['s' => $status, 'o' => $orderId, 'sig' => jen_sign($status, $orderId)]), true, 303);
  exit;
}
try {
  $raw = $_COOKIE['jen_order'] ?? ($_GET['o'] ?? '') . '.' . ($_GET['t'] ?? '');
  [$id, $sig] = array_pad(explode('.', (string)$raw, 2), 2, '');
  if (!preg_match('/^JEN-\d{6}-[A-Z0-9]{6}$/', $id) || !hash_equals(jen_sign('pending', $id), (string)$sig)) jen_back('error');

  $o = jen_pending_update(function (&$list) use ($id) {
    foreach ($list as &$p) if ($p['id'] === $id) { $was = $p['done']; $p['done'] = true; return $p + ['was' => $was]; }
    return null;
  });
  if (!$o) jen_back('error');
  if (empty($o['was'])) {                                   // first visit only: repeated visits never re-send emails
    $rec = jen_add_order($id, $o['state']);
    if ($rec !== 'dup') {
      $o['orderId'] = $id; $o['amount'] = JEN_AMOUNT; $o['trackingId'] = 'Check payae dashboard';
      jen_send_customer($o); jen_send_owner($o);
    }
  }
  jen_back('success', $id);
} catch (Throwable $e) {
  error_log('payment-return error: ' . $e->getMessage());
  jen_back('error');
}
