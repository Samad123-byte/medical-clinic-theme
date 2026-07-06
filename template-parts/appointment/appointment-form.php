<section class="appointment-form-section">

    <div class="container">

        <div class="appointment-form-wrapper">

            <div class="section-heading">

                <span class="section-subtitle">
                    Appointment Form
                </span>

                <h2>
                    Schedule Your Visit
                </h2>

                <p>
                    Complete the form below and our team will contact you to confirm your appointment.
                </p>

            </div>

            <?php if (isset($_GET['success'])) : ?>

                <div class="success-message">
                    <span class="success-icon">✔</span>
                    Your appointment request has been submitted successfully.
                </div>

            <?php endif; ?>

            <form
                class="appointment-form"
                method="POST"
                action="<?php echo esc_url(get_permalink()); ?>"
            >

                <?php wp_nonce_field('clinic_appointment_form','appointment_nonce'); ?>

                <div class="form-grid">

                    <div class="form-group">

                        <label>Full Name</label>

                        <input
                            type="text"
                            name="name"
                            placeholder="Enter your full name"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label>Email</label>

                        <input
                            type="email"
                            name="email"
                            placeholder="you@example.com"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label>Phone Number</label>

                        <input
                            type="text"
                            name="phone"
                            placeholder="03XX-XXXXXXX"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label>Select Doctor</label>

                        <div class="select-wrapper">

                            <select name="doctor" required>

                                <option value="">
                                    Select Doctor
                                </option>

                                <?php

                                $doctors = new WP_Query(array(

                                    'post_type' => 'doctor',
                                    'posts_per_page' => -1

                                ));

                                while($doctors->have_posts()) :

                                    $doctors->the_post();

                                ?>

                                    <option value="<?php the_title(); ?>">

                                        <?php the_title(); ?>

                                    </option>

                                <?php endwhile;

                                wp_reset_postdata();

                                ?>

                            </select>

                        </div>

                    </div>

                    <div class="form-group">

                        <label>Select Service</label>

                        <div class="select-wrapper">

                            <select name="service" required>

                                <option value="">
                                    Select Service
                                </option>

                                <?php

                                $services = new WP_Query(array(

                                    'post_type' => 'service',
                                    'posts_per_page' => -1

                                ));

                                while($services->have_posts()) :

                                    $services->the_post();

                                ?>

                                    <option value="<?php the_title(); ?>">

                                        <?php the_title(); ?>

                                    </option>

                                <?php endwhile;

                                wp_reset_postdata();

                                ?>

                            </select>

                        </div>

                    </div>

                    <div class="form-group">

                        <label>Preferred Date</label>

                        <input
                            type="date"
                            name="appointment_date"
                            required
                        >

                    </div>

                    <div class="form-group">

                        <label>Preferred Time</label>

                        <input
                            type="time"
                            name="appointment_time"
                            required
                        >

                    </div>

                </div>

                <div class="form-group form-group-full">

                    <label>Additional Notes</label>

                    <textarea
                        name="message"
                        rows="5"
                        placeholder="Tell us anything else we should know (optional)"
                    ></textarea>

                </div>

                <button
                    type="submit"
                    class="btn btn-submit"
                    name="submit_appointment"
                >
                    Book Appointment →
                </button>

            </form>

        </div>

    </div>

</section>