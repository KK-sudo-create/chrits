<?php
// Gmail SMTP (app password) through PHPMailer + the pink Jenora email template.
require_once __DIR__ . '/phpmailer/Exception.php';
require_once __DIR__ . '/phpmailer/PHPMailer.php';
require_once __DIR__ . '/phpmailer/SMTP.php';
use PHPMailer\PHPMailer\PHPMailer;

function jen_send($to, $subject, $html, $replyTo = null) {
  $dry = cfg('MAIL_DRY_RUN');                       // local testing only: writes the email to a file instead of sending
  if ($dry) { file_put_contents($dry, json_encode(['to' => $to, 'subject' => $subject, 'html' => $html]) . "\n", FILE_APPEND); return true; }
  $from = cfg('MAIL_FROM', 'hello@jenorastudio.com'); $pass = cfg('SMTP_PASSWORD');
  try {
    $m = new PHPMailer(true);
    if ($pass) {
      $m->isSMTP(); $m->Host = cfg('SMTP_HOST', 'smtp.hostinger.com'); $m->SMTPAuth = true; $m->Username = cfg('SMTP_USER', $from); $m->Password = $pass;
      $m->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; $m->Port = (int)cfg('SMTP_PORT', 465); $m->Timeout = 12;
    } else { $m->isMail(); }
    $m->CharSet = 'UTF-8'; $m->setFrom($from, cfg('MAIL_FROM_NAME', 'Jenora Studio')); $m->addAddress($to);
    $m->addReplyTo($replyTo ?: (cfg('OWNER_EMAIL') ?: $from));
    $m->isHTML(true); $m->Subject = $subject; $m->Body = $html; $m->AltBody = trim(strip_tags(preg_replace('/<br\s*\/?>/i', "\n", $html)));
    $m->send(); return true;
  } catch (\Throwable $e) { error_log('Email failed (' . $subject . '): ' . $e->getMessage()); return false; }
}

const JEN_FONT = "Georgia,'Times New Roman',serif";
function jen_shell($inner) {
  $f = JEN_FONT; $wa = JEN_WHATSAPP;
  return '<!doctype html><html><body style="margin:0;padding:0;background:#f9f9f9">'
  . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f8c6d1"><tr><td align="center" style="padding:28px 12px">'
  . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:6px"><tr><td style="padding:30px 30px 26px;font-family:' . $f . ';color:#2b0f1a;font-size:16px;line-height:1.55">'
  . $inner
  . '<p style="margin:26px 0 0;font-size:13px;color:#8a6070">Jenora Studio · Sharjah Tower, Opposite Ansar Mall, Al Taawun, Sharjah, UAE<br>WhatsApp +' . $wa . '</p>'
  . '</td></tr></table></td></tr></table></body></html>';
}
function jen_row($k, $v, $extra = '') {
  $f = JEN_FONT;
  return '<tr><td style="width:38%;background:#fff1f4;color:#7a3550;font-weight:bold;font-size:14px;padding:14px 16px;border-top:1px solid #f0a6b8;font-family:' . $f . '">' . $k . '</td><td style="padding:14px 16px;border-top:1px solid #f0a6b8;font-family:' . $f . ';' . $extra . '">' . $v . '</td></tr>';
}
function jen_table($rows) {
  return '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #f0a6b8;border-radius:14px;border-collapse:separate;overflow:hidden;margin:18px 0"><tbody>' . $rows . '</tbody></table>';
}
function jen_launch() {
  $iso = cfg('LAUNCH_ISO'); $launched = $iso && time() >= strtotime($iso);
  return ['text' => cfg('LAUNCH_DATE_TEXT', '9 December 2026'), 'launched' => $launched, 'url' => cfg('WORKSHOP_ACCESS_URL')];
}
function jen_details_rows($o) {
  $l = jen_launch(); $amt = esc($o['amount'] ?: JEN_AMOUNT); $c = JEN_CURRENCY;
  return jen_row('Name', esc($o['name'])) . jen_row('WhatsApp', esc($o['phone'])) . jen_row('Email', esc($o['email']), 'color:#e63946')
    . jen_row('Workshop', esc(JEN_PRODUCT)) . jen_row('Fee / Total', "$c $amt · Total $c $amt") . jen_row('Access date', esc($l['text']))
    . jen_row('Reference', '<b>' . esc($o['orderId']) . '</b>') . jen_row('Payment ID', esc($o['trackingId'] ?: '-'));
}
function jen_access_note() {
  $l = jen_launch();
  $box = function ($inner) { return '<div style="border:2px solid #f5c518;background:#fff8dc;border-radius:16px;padding:16px 18px;margin:6px 0 0;font-size:15px">' . $inner . '</div>'; };
  if ($l['launched'] && $l['url']) return $box('<b>Your workshop is live.</b> Watch it any time, pause and replay as you like:<br><br><a href="' . esc($l['url']) . '" style="background:#e63946;color:#fff;padding:11px 22px;border-radius:999px;text-decoration:none;font-weight:bold;display:inline-block">Watch the workshop</a>');
  if ($l['launched']) return $box('<b>Your workshop is live.</b> We are sending your personal access link to this email address shortly. Please check your spam folder too.');
  return $box('<b>When do I get access?</b><br>The workshop becomes available on <b>' . esc($l['text']) . '</b>. We will email your access link to this address on launch day. Nothing else is needed from you. You can then watch online anytime, pause, replay and learn at your own pace.');
}
function jen_send_customer($o) {
  $first = esc(explode(' ', trim($o['name']))[0]);
  $html = jen_shell('<h2 style="margin:0 0 10px;color:#e63946;font-size:24px">Thank you, ' . $first . '! 🎄</h2>'
    . '<p style="margin:0">Your payment was successful and your place in the <b>' . esc(JEN_PRODUCT) . '</b> is confirmed. Your details are below:</p>'
    . jen_table(jen_details_rows($o)) . jen_access_note()
    . '<p style="margin:18px 0 0;font-size:15px">Craft materials (pipe cleaners and supplies) are purchased separately from our <a href="https://jenorastudio.com/store" style="color:#e63946">Jenora Studio store</a>.</p>'
    . '<p style="margin:10px 0 0;font-size:15px">Questions? Just reply to this email or message us on <a href="https://wa.me/' . JEN_WHATSAPP . '" style="color:#e63946">WhatsApp</a>.</p>');
  return jen_send($o['email'], 'Order Confirmed: ' . JEN_PRODUCT . ' (' . $o['orderId'] . ')', $html);
}
function jen_send_owner($o) {
  $to = cfg('OWNER_EMAIL') ?: cfg('MAIL_FROM', 'hello@jenorastudio.com'); if (!$to) return false;
  $rows = jen_details_rows($o) . jen_row('Address', esc($o['address'] ?: '-') . ', ' . esc($o['city']) . ', ' . esc($o['state'])) . jen_row('Source', esc($o['src'] ?: 'direct'));
  $html = jen_shell('<p style="margin:0">The customer returned from the payment page. Please verify the payment in your payae dashboard. Details below:</p>' . jen_table($rows)
    . '<p style="margin:0;font-size:14px;color:#8a6070">Keep these emails: they are your list of buyers to send the access link to on launch day.</p>');
  return jen_send($to, 'Payment received: ' . $o['orderId'] . ' (' . JEN_CURRENCY . ' ' . ($o['amount'] ?: JEN_AMOUNT) . ') - verify in payae', $html, $o['email']);
}

// ---- Email sent the moment the customer clicks "Place order & pay" (payment still pending) ----
function jen_received_html($o, $forOwner = false) {
  $f = "Arial,Helvetica,sans-serif"; $c = JEN_CURRENCY; $amt = esc(JEN_AMOUNT); $pay = esc(cfg('PAYAE_URL'));
  $name = esc($o['name']); $id = esc($o['id']);
  $intro = $forOwner
    ? "A customer has clicked <b>Place order &amp; pay</b> and was sent to the payment page. Payment is <b>not confirmed yet</b>; you will get another email when they return from paying."
    : "We've received and reserved your order <b>$id</b>. If you haven't completed payment yet, use the \"Pay now\" button below. You'll receive a separate email once payment is confirmed.";
  $contact = $forOwner ? "<p style=\"margin:14px 0 0;font-size:14px;text-align:left\"><b>Customer</b><br>$name<br>" . esc($o['email']) . "<br>" . esc($o['phone']) . "<br>Source: " . esc($o['src'] ?: 'direct') . "</p>" : '';
  return '<!doctype html><html><body style="margin:0;padding:24px 12px;background:#ffffff;font-family:' . $f . ';color:#222">'
  . '<div style="max-width:560px;margin:0 auto;background:#fffaf6;border:1px solid #f0a6b8;border-radius:10px;padding:28px 22px;text-align:center">'
  . '<h2 style="margin:0 0 14px;color:#d6336c;font-size:22px">' . ($forOwner ? 'New order started' : 'Thank you for your order!') . '</h2>'
  . ($forOwner ? '' : "<p style=\"margin:0 0 12px;font-size:15px\">Hi $name,</p>")
  . '<p style="margin:0 0 12px;font-size:13px;line-height:1.5">' . $intro . '</p>'
  . '<p style="margin:0 0 18px"><a href="' . $pay . '" style="display:inline-block;background:#d6336c;color:#fff;text-decoration:none;padding:12px 24px;border-radius:999px;font-weight:bold;font-size:14px">Pay now</a></p>'
  . '<div style="background:#fff;border-radius:8px;padding:16px;text-align:left"><div style="font-weight:bold;font-size:15px;border-bottom:1px solid #eee;padding-bottom:8px">Your Order Items</div>'
  . '<div style="border:1px solid #f0a6b8;border-radius:6px;padding:10px 12px;margin-top:12px;font-size:13px"><b>1x ' . esc(JEN_PRODUCT) . '</b><br>Line Total: ' . "$c $amt" . '</div></div>'
  . '<div style="background:#fff;border-radius:8px;padding:14px 16px;margin-top:12px;text-align:left;font-size:14px">'
  . '<table role="presentation" width="100%" cellpadding="3" cellspacing="0"><tr><td>Subtotal</td><td align="right">' . "$c $amt" . '</td></tr><tr><td>Delivery</td><td align="right">Digital, no delivery</td></tr><tr><td><b>Total</b></td><td align="right"><b>' . "$c $amt" . '</b></td></tr></table></div>'
  . '<div style="background:#fff;border-radius:8px;padding:14px 16px;margin-top:12px;text-align:left;font-size:12px;line-height:1.5"><b style="font-size:12px">Billing Address:</b><br>' . esc($o['address']) . '<br>' . esc($o['city']) . ', ' . esc($o['state']) . '</div>'
  . $contact
  . '<p style="margin:22px 0 0;font-size:13px;color:#555">Warmly,<br>The Jenora Studio Team</p>'
  . '<p style="margin:12px 0 0;font-size:12px;color:#8a6070">Questions? Reply to this email or WhatsApp +' . JEN_WHATSAPP . '</p>'
  . '</div></body></html>';
}
function jen_send_received_customer($o) {
  return jen_send($o['email'], 'Order Confirmation: ' . $o['id'] . ' - Jenora Studio', jen_received_html($o, false));
}
function jen_send_received_owner($o) {
  $to = cfg('OWNER_EMAIL') ?: cfg('MAIL_FROM', 'hello@jenorastudio.com');
  return jen_send($to, 'New order started (payment pending): ' . $o['id'], jen_received_html($o, true), $o['email']);
}
