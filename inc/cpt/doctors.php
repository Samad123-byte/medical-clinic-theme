<?php

function medical_clinic_doctors_cpt()
{

    $args = array(

        'labels' => array(

            'name' => 'Doctors',

            'singular_name' => 'Doctor',

        ),

        'public' => true,

        'has_archive' => false,

        'menu_icon' => 'dashicons-businessperson',

        'supports' => array(

            'title',
            'editor',
            'thumbnail'

        ),

        'rewrite' => array(

            'slug' =>  'our-doctors'

        ),

        'show_in_rest' => true

    );

    register_post_type('doctor', $args);

}

add_action('init', 'medical_clinic_doctors_cpt');