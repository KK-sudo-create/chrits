<?php
require dirname(__DIR__) . '/private/lib/bootstrap.php';
header('Content-Type: text/html; charset=utf-8'); header('Cache-Control: no-store');

function jen_page($title, $emoji, $msg, $extra = '') {
  echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>' . esc($title) . '</title>'
  . '<style>body{font-family:system-ui,sans-serif;background:#faf6f1;margin:0;display:grid;place-items:center;min-height:100vh;padding:20px}.c{background:#fff;max-width:480px;padding:36px 28px;border-radius:24px;box-shadow:0 8px 30px rgba(0,0,0,.08);text-align:center}h1{margin:10px 0}p{color:#555;line-height:1.55}a.b{display:inline-block;margin-top:18px;background:#c0392b;color:#fff;padding:13px 24px;border-radius:999px;text-decoration:none;font-weight:700}</style></head>'
  . '<body><div class="c"><div style="font-size:48px">' . $emoji . '</div><h1>' . esc($title) . '</h1><p>' . $msg . '</p>' . $extra . '</div></body></html>';
  exit;
}
$mail = 'jenorastudiodm@gmail.com';
$help = '<p style="font-size:14px">Need help? <a href="https://wa.me/' . JEN_WHATSAPP . '">WhatsApp us</a> or email <a href="mailto:' . $mail . '">' . $mail . '</a>.</p>';
$retry = '<a class="b" href="' . jen_app_url() . '/checkout.html">Try again</a>';

$s = $_GET['s'] ?? ''; $o = $_GET['o'] ?? ''; $sig = $_GET['sig'] ?? '';
if (!$s || !hash_equals(jen_sign($s, $o), (string)$sig) || ($o !== '' && !preg_match('/^JEN-\d{6}-[A-Z0-9]{6}$/', $o))) {
  http_response_code(400);
  jen_page('Invalid link', '⚠️', 'Please start from the checkout page.', '<a class="b" href="' . jen_app_url() . '/checkout.html">Go to checkout</a>');
}
if ($s === 'success') jen_page('Payment successful 🎉', '✅', 'Thank you! Your order <b>' . esc($o) . '</b> is confirmed.<br>We have emailed your confirmation and access details. If you can\'t see it, check your spam folder.', $help . '<a class="b" href="' . jen_app_url() . '/index.html">Back to home</a>');
if ($s === 'cancelled') jen_page('Payment cancelled', '↩️', 'You cancelled the payment. No money was taken.', $retry);
if ($s === 'verify') jen_page('We are checking your payment', '⏳', 'We received your payment for order <b>' . esc($o) . '</b> but need to verify it manually. We will email you shortly.', $help);
if ($s === 'failed') jen_page('Payment not completed', '❌', 'Your payment did not go through and no order was placed.', $retry);
jen_page('Something went wrong', '⚠️', 'We could not verify your payment response. If money was deducted, please contact us with your order number.', $help . $retry);
