<?php

function medical_clinic_appointments_cpt()
{
    $args = array(

        'labels' => array(

            'name'          => 'Appointments',
            'singular_name' => 'Appointment',

        ),

        'public' => false,

        'show_ui' => true,

        'menu_icon' => 'dashicons-calendar-alt',

        'supports' => array(
            'title'
        ),

    );

    register_post_type('appointment', $args);
}

add_action('init', 'medical_clinic_appointments_cpt');


/*
===================================
Appointment Admin Columns
===================================
*/

function medical_clinic_appointment_columns($columns)
{

    return array(

        'cb' => $columns['cb'],

        'title' => 'Patient',

        'doctor' => 'Doctor',

        'service' => 'Service',

        'appointment_date' => 'Date',

        'appointment_time' => 'Time',

        'patient_email' => 'Email',

        'patient_phone' => 'Phone',

        'date' => 'Created',

    );

}

add_filter(
    'manage_appointment_posts_columns',
    'medical_clinic_appointment_columns'
);


/*
===================================
Display Appointment Data
===================================
*/

function medical_clinic_appointment_column_content($column, $post_id)
{

    switch ($column) {

        case 'doctor':
            echo esc_html(get_field('doctor', $post_id));
            break;

        case 'service':
            echo esc_html(get_field('service', $post_id));
            break;

        case 'appointment_date':
            echo esc_html(get_field('appointment_date', $post_id));
            break;

        case 'appointment_time':
            echo esc_html(get_field('appointment_time', $post_id));
            break;

        case 'patient_email':
            echo esc_html(get_field('patient_email', $post_id));
            break;

        case 'patient_phone':
            echo esc_html(get_field('patient_phone', $post_id));
            break;

    }

}

add_action(
    'manage_appointment_posts_custom_column',
    'medical_clinic_appointment_column_content',
    10,
    2
);

/*
===================================
Sortable Columns
===================================
*/

function medical_clinic_sortable_appointment_columns($columns)
{

    $columns['appointment_date'] = 'appointment_date';

    $columns['doctor'] = 'doctor';

    return $columns;

}

add_filter(
    'manage_edit-appointment_sortable_columns',
    'medical_clinic_sortable_appointment_columns'
);