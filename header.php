<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

    <meta charset="<?php bloginfo('charset'); ?>">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<header class="site-header">

    <div class="container header-container">

        <div class="logo">

            <?php
            if (has_custom_logo()) {

                the_custom_logo();

            } else {
                ?>

                <h2><?php bloginfo('name'); ?></h2>

            <?php } ?>

        </div>

       <button class="menu-toggle">
    ☰
</button>

<nav class="main-navigation">

    <?php

    wp_nav_menu(array(

        'theme_location' => 'primary',

        'container' => false,

        'menu_class' => 'nav-menu'

    ));

    ?>

</nav>

    </div>

</header>