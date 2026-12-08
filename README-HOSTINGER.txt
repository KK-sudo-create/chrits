JENORA STUDIO - PHP VERSION (works in public_html OR in any sub-folder)

Upload into the folder: index.html, checkout.html, .htaccess, api/, private/ (all in the SAME folder).

1. private/config.php: put the password of the hello@jenorastudio.com mailbox in SMTP_PASSWORD (Hostinger > Emails). Left empty, the server's built-in mail is used instead. No API keys are needed anywhere.
2. private/data must be writable (755/775).
3. Domain connected + SSL on (HTTPS required).
4. In your payae link settings set the redirect/return URL after payment to:
     https://YOUR-ADDRESS/api/payment-return.php
5. Quick checks: .../api/recent-orders.php shows {"orders":[],...}; .../private/config.php must be Forbidden or blank.

Emails (4 per order, each goes to the customer and to hello@jenorastudio.com):
  - When "Place order & pay" is clicked: "Order Confirmation" (payment pending, with a Pay now button).
  - When the customer returns from payae: "Order Confirmed". Verify the payment in the payae dashboard before sending access.
Home-page popup is shown after the customer returns from payae.


Popup behaviour: the homepage shows a clearly labelled sample-activity notification after 5 seconds, then repeats every 15-20 seconds using the sample emirates list. It does not read or depend on real orders.
