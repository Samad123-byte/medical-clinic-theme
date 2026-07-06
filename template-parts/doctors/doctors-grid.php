<section class="doctors-section">

    <div class="container">

        <div class="section-heading">

            <span class="section-subtitle">
                Our Medical Specialists
            </span>

            <h2>
                Meet Our Expert Doctors
            </h2>

            <p>
                Our experienced healthcare professionals are committed to providing exceptional medical care with compassion and expertise.
            </p>

        </div>

        <?php

        $doctors = new WP_Query(array(

            'post_type' => 'doctor',

            'posts_per_page' => -1,

            'orderby' => 'menu_order',

            'order' => 'ASC'

        ));

        ?>

        <?php if($doctors->have_posts()) : ?>

            <div class="doctor-grid">

                <?php while($doctors->have_posts()) : $doctors->the_post(); ?>

                    <div class="doctor-card">

                        <div class="doctor-image">

                            <?php the_post_thumbnail('large'); ?>

                        </div>

                        <div class="doctor-content">

                            <h3><?php the_title(); ?></h3>

                            <span class="doctor-speciality">

                                <?php the_field('specialization'); ?>

                            </span>

                            <p class="doctor-description">

                                <?php echo wp_trim_words(get_the_content(),18); ?>

                            </p>

                            <ul class="doctor-info">

                                <li>

                                    <strong>Qualification:</strong>

                                    <?php the_field('qualification'); ?>

                                </li>

                                <li>

                                    <strong>Experience:</strong>

                                    <?php the_field('experience'); ?> Years

                                </li>

                                <li>

                                    <strong>Fee:</strong>

                                    PKR <?php the_field('consultation_fee'); ?>

                                </li>

                                <li>

                                    <strong>Working Days:</strong>

                                    <?php the_field('working_days'); ?>

                                </li>

                                <li>

                                    <strong>Hours:</strong>

                                    <?php the_field('working_hours'); ?>

                                </li>

                            </ul>

                            <div class="doctor-contact">

                                <p>

                                    📧 <?php the_field('doctor_email'); ?>

                                </p>

                                <p>

                                    📞 <?php the_field('doctor_phone'); ?>

                                </p>

                            </div>

                            

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

            <?php wp_reset_postdata(); ?>

        <?php endif; ?>

    </div>

</section>