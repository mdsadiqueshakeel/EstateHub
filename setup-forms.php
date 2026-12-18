<?php
if ( PHP_SAPI !== 'cli' || ! defined('WP_CLI') || ! WP_CLI ) {
    http_response_code(403);
    exit;
}
if ( ! class_exists('WPCF7_ContactForm') ) WP_CLI::error('Activate Contact Form 7 first.');
foreach ( ['general'=>'General contact','inquiry'=>'Property inquiry'] as $key=>$title ) {
    $option = 'estatehub_form_'.$key;
    if ( get_post_type((int)get_option($option)) === 'wpcf7_contact_form' ) continue;
    $form = WPCF7_ContactForm::get_template(['title'=>$title]);
    $fields = '<label>Name [text* your-name autocomplete:name maxlength:100]</label>
<label>Email [email* your-email autocomplete:email]</label>
<label>Phone [tel* your-phone autocomplete:tel minlength:7 maxlength:24]</label>
<label>Message [textarea* your-message maxlength:2000]</label>
[submit "Send message"]';
    $mail = $form->prop('mail');
    $mail['subject'] = 'EstateHub — '.$title;
    $mail['body'] = "From: [your-name] <[your-email]>\nPhone: [your-phone]\n\n[your-message]";
    if ( $key === 'inquiry' ) {
        $mail['subject'] .= ' #L[_post_id]';
        $mail['body'] .= "\n\nProperty: [_post_title] (#L[_post_id])\n[_post_url]";
    }
    $messages = $form->prop('messages');
    $messages['mail_sent_ng'] = 'Delivery failed. Check the local mail server before trying again.';
    $form->set_properties(['form'=>$fields,'mail'=>$mail,'messages'=>$messages]);
    $id = $form->save();
    if ( ! $id ) WP_CLI::error("Could not save $title");
    update_option($option,$id);
    WP_CLI::log("$title $id");
}
