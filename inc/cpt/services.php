<?php

function medical_clinic_services_cpt()
{

    $args = array(

        'labels' => array(

            'name' => 'Services',

            'singular_name' => 'Service',

        ),

        'public' => true,

        'has_archive' => true,

        'menu_icon' => 'dashicons-heart',

        'supports' => array(

            'title',

            'editor',

            'thumbnail'

        )

    );

    register_post_type('service', $args);

}

add_action('init', 'medical_clinic_services_cpt');