<footer class="site-footer">

    <div class="container footer-container">

        <!-- About -->
        <div class="footer-column">

            <h2 class="footer-logo">Medical Clinic</h2>

            <p>
                We provide trusted healthcare with experienced doctors,
                advanced technology, and compassionate patient care.
            </p>

        </div>

        <!-- Quick Links -->
        <div class="footer-column">

            <h3>Quick Links</h3>

           <?php

wp_nav_menu(array(

    'theme_location' => 'footer',

    'container'      => false,

    'menu_class'     => 'footer-menu'

));

?>

        </div>

        <!-- Services -->
        <div class="footer-column">

            <h3>Our Services</h3>

            <ul>

                <li>General Checkup</li>

                <li>Cardiology</li>

                <li>Laboratory</li>

                <li>Emergency Care</li>

                <li>Pediatrics</li>

            </ul>

        </div>

        <!-- Contact -->
        <div class="footer-column">

            <h3>Contact Us</h3>

            <p>📍 Lahore, Pakistan</p>

            <p>📞 +92 300 1234567</p>

            <p>✉ info@medicalclinic.com</p>

        </div>

    </div>

    <div class="footer-bottom">

        <p>
            © <?php echo date('Y'); ?> Medical Clinic. All Rights Reserved.
        </p>

    </div>

</footer>

<?php wp_footer(); ?>

</body>
</html>