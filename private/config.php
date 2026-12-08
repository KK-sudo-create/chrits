<?php
// Private settings. This file only returns an array, so even if someone opened its address they would see a blank page. The folder is also blocked by .htaccess.
return [
  // --- Payment page (payae) ---
  'PAYAE_URL' => 'https://payae.cc/S4941D295E030CBC1D7859723B1D6E1C1',

  // --- Email (sent with PHPMailer from hello@jenorastudio.com) ---
  'MAIL_FROM' => 'hello@jenorastudio.com',
  'MAIL_FROM_NAME' => 'Jenora Studio',
  'OWNER_EMAIL' => 'hello@jenorastudio.com',        // where the owner copies are sent
  // Hostinger mailbox login. Put the mailbox password below. If it is left empty, emails are sent with the server's built-in mail instead.
  'SMTP_HOST' => 'smtp.hostinger.com',
  'SMTP_PORT' => 465,
  'SMTP_USER' => 'hello@jenorastudio.com',
  'SMTP_PASSWORD' => 'Jenora@2026$',

  // --- Launch ---
  'LAUNCH_ISO' => '2026-12-09T00:00:00+04:00',
  'LAUNCH_DATE_TEXT' => '9 December 2026',
  'WORKSHOP_ACCESS_URL' => '',                                // private video link, used once the workshop is live

  // --- "Someone just enrolled" popup ---
  'POPUP_SHOW_FROM' => '',                                    // when going live, e.g. '2026-12-07T00:00:00+04:00' hides earlier test orders
  'POPUP_MAX_AGE_DAYS' => 30,
];
