<?php

if (!defined('ABSPATH')) {
    exit;
}

function medical_clinic_handle_contact_form()
{
    if (!isset($_POST['submit_contact_form'])) {
        return;
    }

    // Verify nonce
    if (
        !isset($_POST['clinic_nonce']) ||
        !wp_verify_nonce($_POST['clinic_nonce'], 'clinic_contact_form')
    ) {
        return;
    }

    // Sanitize input
    $name    = sanitize_text_field($_POST['name']);
    $email   = sanitize_email($_POST['email']);
    $phone   = sanitize_text_field($_POST['phone']);
    $subject = sanitize_text_field($_POST['subject']);
    $message = sanitize_textarea_field($_POST['message']);

    // Validate email
    if (!is_email($email)) {
        wp_die('Invalid email address');
    }

    
$post_id = wp_insert_post([
    'post_type'   => 'message',
    'post_title'  => $subject . ' - ' . $name,
    'post_content' =>
        "Name: $name\n" .
        "Email: $email\n" .
        "Phone: $phone\n\n" .
        "Message:\n$message",
    'post_status' => 'publish'
]);

    /* =====================================================
        1. EMAIL TO ADMIN (YOU / CLINIC)
    ===================================================== */

    $admin_email = get_option('admin_email');

    $admin_subject = "New Contact Form Message: " . $subject;

    $admin_body = "
        <h2>New Contact Message</h2>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Subject:</strong> $subject</p>
        <p><strong>Message:</strong><br>$message</p>
    ";

    $admin_headers = array('Content-Type: text/html; charset=UTF-8');

    wp_mail($admin_email, $admin_subject, $admin_body, $admin_headers);

    /* =====================================================
        2. EMAIL TO USER (CONFIRMATION)
    ===================================================== */

    $user_subject = "We received your message - Medical Clinic";

    $user_body = "
        <h2>Thank you $name</h2>
        <p>We have received your message and will contact you soon.</p>
        <hr>
        <p><strong>Your Message:</strong></p>
        <p>$message</p>
    ";

    wp_mail($email, $user_subject, $user_body, $admin_headers);

    /* =====================================================
        3. REDIRECT (IMPORTANT - CLEAN UX)
    ===================================================== */

    wp_redirect(add_query_arg('contact', 'success', wp_get_referer()));
    exit;
}

add_action('init', 'medical_clinic_handle_contact_form');