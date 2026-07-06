<section class="services-grid-section">

    <div class="container">

        <?php

        $services = new WP_Query(array(

            'post_type'      => 'service',
            'posts_per_page' => -1,
            'post_status'    => 'publish'

        ));

        ?>

        <?php if ($services->have_posts()) : ?>

            <div class="services-grid">

                <?php while ($services->have_posts()) : $services->the_post(); ?>

                    <article class="service-card">

                        <?php if (has_post_thumbnail()) : ?>

                            <div class="service-image">

                                <a href="<?php the_permalink(); ?>">

                                    <?php the_post_thumbnail('large'); ?>

                                </a>

                            </div>

                        <?php endif; ?>

                        <div class="service-content">

                            <?php if (get_field('service_price')) : ?>

                                <span class="service-price">

                                    <?php the_field('service_price'); ?>

                                </span>

                            <?php endif; ?>

                            <h3>

                                <a href="<?php the_permalink(); ?>">

                                    <?php the_title(); ?>

                                </a>

                            </h3>

                            <?php if (get_field('short_description')) : ?>

                                <p>

                                    <?php the_field('short_description'); ?>

                                </p>

                            <?php else : ?>

                                <p>

                                    <?php echo wp_trim_words(get_the_content(), 18); ?>

                                </p>

                            <?php endif; ?>

                           

                        </div>

                    </article>

                <?php endwhile; ?>

            </div>

            <?php wp_reset_postdata(); ?>

        <?php else : ?>

            <p>No services found.</p>

        <?php endif; ?>

    </div>

</section>