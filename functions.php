<?php

/**
 * ===================================
 * Load CSS & JS
 * ===================================
 */

function medical_clinic_enqueue_assets()
{
    wp_enqueue_style(
        'medical-clinic-style',
        get_template_directory_uri() . '/assets/css/style.css',
        array(),
        '1.0'
    );

    wp_enqueue_script(
        'medical-clinic-script',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0',
        true
    );

    // Contact form AJAX script - only loads on the contact page
    if (is_page_template('page-contact.php')) {

        wp_enqueue_script(
            'medical-clinic-contact-form',
            get_template_directory_uri() . '/assets/js/contact-form.js',
            array(),
            '1.0',
            true
        );

        wp_localize_script('medical-clinic-contact-form', 'clinicContactForm', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
        ));

    }
}

add_action('wp_enqueue_scripts', 'medical_clinic_enqueue_assets');


/**
 * ===================================
 * Theme Setup
 * ===================================
 */

function medical_clinic_theme_setup()
{

    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    add_theme_support('custom-logo');

add_theme_support('html5', array(
    'search-form',
    'comment-form',
    'comment-list',
    'gallery',
    'caption',
    'style',
    'script'
));

    register_nav_menus(array(

        'primary' => 'Primary Menu',
        'footer'  => 'Footer Menu',

    ));

}

add_action('after_setup_theme', 'medical_clinic_theme_setup');


function medical_clinic_register_messages_cpt() {

    register_post_type('message', [
        'labels' => [
            'name' => 'Messages',
            'singular_name' => 'Message'
        ],
        'public' => false,
        'show_ui' => true,
        'menu_icon' => 'dashicons-email-alt',
        'supports' => ['title', 'editor'],
    ]);

}
add_action('init', 'medical_clinic_register_messages_cpt');

require_once get_template_directory() . '/inc/cpt/services.php';
require_once get_template_directory() . '/inc/cpt/doctors.php';
require_once get_template_directory() . '/inc/cpt/appointments.php';
require_once get_template_directory() . '/inc/contact-form/form-handler.php';
require get_template_directory() . '/inc/appointment-form/appointment-handler.php';