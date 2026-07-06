<?php

if (!defined('ABSPATH')) {
    exit;
}

function medical_clinic_handle_appointment_form()
{

    if (!isset($_POST['submit_appointment'])) {
        return;
    }

    if (
        !isset($_POST['appointment_nonce']) ||
        !wp_verify_nonce($_POST['appointment_nonce'], 'clinic_appointment_form')
    ) {
        return;
    }

    $name    = sanitize_text_field($_POST['name']);
    $email   = sanitize_email($_POST['email']);
    $phone   = sanitize_text_field($_POST['phone']);
    $doctor  = sanitize_text_field($_POST['doctor']);
    $service = sanitize_text_field($_POST['service']);
    $date    = sanitize_text_field($_POST['appointment_date']);
    $time    = sanitize_text_field($_POST['appointment_time']);
    $message = sanitize_textarea_field($_POST['message']);

    if (!is_email($email)) {
        wp_die('Invalid email address.');
    }

    /*
    ==================================
    Save Appointment
    ==================================
    */

    $appointment_id = wp_insert_post(array(

        'post_type'   => 'appointment',

        'post_status' => 'publish',

        'post_title'  => $name . ' - ' . $date,

    ));

    if ($appointment_id) {

        update_field('patient_name', $name, $appointment_id);

        update_field('patient_email', $email, $appointment_id);

        update_field('patient_phone', $phone, $appointment_id);

        update_field('doctor', $doctor, $appointment_id);

        update_field('service', $service, $appointment_id);

        update_field('appointment_date', $date, $appointment_id);

        update_field('appointment_time', $time, $appointment_id);

        update_field('notes', $message, $appointment_id);
    }

    /*
    ==================================
    Send Email To Admin
    ==================================
    */

    $to = get_option('admin_email');

    $subject = 'New Appointment Request';

    $body = "

A new appointment has been submitted.

-------------------------------------

Patient Name: $name

Email: $email

Phone: $phone

Doctor: $doctor

Service: $service

Preferred Date: $date

Preferred Time: $time

Notes:

$message

";

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8'
    );

    wp_mail($to, $subject, $body, $headers);

    /*
    ==================================
    Send Confirmation To Patient
    ==================================
    */

    $patient_subject = 'Appointment Request Received';

    $patient_body = "

Hi $name,

Thank you for booking an appointment with our clinic.

We have received your request.

Doctor: $doctor

Service: $service

Preferred Date: $date

Preferred Time: $time

Our staff will contact you shortly to confirm your appointment.

Thank you.

Medical Clinic

";

    wp_mail($email, $patient_subject, $patient_body, $headers);

    /*
    ==================================
    Redirect
    ==================================
    */

    wp_redirect(
        add_query_arg(
            'success',
            '1',
            get_permalink()
        )
    );

    exit;
}

add_action('init', 'medical_clinic_handle_appointment_form');