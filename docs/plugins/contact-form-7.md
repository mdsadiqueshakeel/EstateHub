# Contact Form 7

## Purpose, setup and placement

Install contact-form-7 6.2.6, activate it, and run `wp eval-file setup-forms.php`. The [script](../../setup-forms.php) starts with WPCF7_ContactForm::get_template(), sets form, mail and message properties, then calls save(). It preserves existing selected forms on repeat runs. Edit them under Contact → Contact Forms. The plugin may also supply its unused starter form.

| Form | Option holding its ID | Template |
| --- | --- | --- |
| General contact | estatehub_form_general | page.php on /contact/ |
| Property inquiry | estatehub_form_inquiry | single-property.php |

This installation uses IDs 47 and 48. Other installations can generate different IDs. The theme helper estate_form() retrieves the local ID and runs this shortcode.

```php
echo do_shortcode('[contact-form-7 id="'.$id.'"]');
```

Actual field tags include `[email* your-email autocomplete:email]` and `[tel* your-phone autocomplete:tel minlength:7 maxlength:24]`. An asterisk marks required fields. Name, email, phone and message are required. CF7 checks type and length. Format validation cannot verify ownership of a phone or mailbox.

## Request lifecycle and storage

CF7 stores each form as wpcf7_contact_form in wp_posts. wp_postmeta holds _form, _mail, _messages and related configuration. wp_options holds the two selected IDs. The browser submits to the plugin's REST feedback endpoint. CF7 validates input and returns field errors, spam status or delivery feedback. On a valid submission it expands the mail tags and calls wp_mail(). WordPress uses PHPMailer. The project does not install an inquiry database or save messages as posts.

The single template renders inside the WordPress Loop. CF7 receives the container post ID. The inquiry mail body uses `[_post_title] (#L[_post_id])` and `[_post_url]`. The visible reference and resulting email can be compared during testing. Treat the reference as context, never as authorization. Useful extension hooks include wpcf7_validate_email*, wpcf7_before_send_mail and wpcf7_mail_sent. This project uses the built-in handlers.

## Local testing

The Windows launcher directs PHP mail to 127.0.0.1 port 18025. Before a demo run a local SMTP catcher with forwarding disabled, for example Mailpit configured to listen on that address. Keep the UI on loopback. No catcher is bundled or kept running. Use fictional data. Submit empty inputs first and check all four errors. Fill the form, submit again and inspect the captured body. In the tested install Solana Villa produced #L8 and its exact permalink. The site-admin recipient is admin@estatehub.test. Reply-To uses the submitted email.

Both forms reached a temporary loopback receiver. External delivery was never tested. Without a listener, expect delivery failure. Real delivery would require a verified sender domain, real recipient, authenticated transport configured outside Git and a fresh end-to-end inbox check. Update the demo notice only after that verification.

## Interview questions

**Why use a mail tag for the property?** One form serves every listing. The current post provides the reference.

**Does a successful wp_mail() prove inbox delivery?** No. It reports transport acceptance. The local test separately inspected the received message.

**Where do I find past inquiries?** This setup has no submission history. CF7 stores the template and configuration.
