<section class="contact-form-section">

    <div class="container">

        <div class="contact-form-wrapper">

            <div class="section-heading">

                <span class="section-subtitle">
                    Send Us a Message
                </span>

                <h2>
                    Contact Our Team
                </h2>

                <p>
                    Fill out the form below and we'll get back to you as soon as possible.
                </p>

            </div>

            <?php if (isset($_GET['contact']) && $_GET['contact'] === 'success') : ?>

                <div id="contact-success-message" class="success-message">
                    <span class="success-icon">✔</span>
                    Message sent successfully! We will contact you soon.
                </div>

            <?php endif; ?>

            <form
                class="contact-form"
                method="POST"
                action="<?php echo esc_url(get_permalink()); ?>"
            >

                <?php wp_nonce_field('clinic_contact_form','clinic_nonce'); ?>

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

                        <label>Phone</label>

                        <input
                            type="text"
                            name="phone"
                            placeholder="03XX-XXXXXXX"
                        >

                    </div>

                    <div class="form-group">

                        <label>Subject</label>

                        <input
                            type="text"
                            name="subject"
                            placeholder="What is this regarding?"
                            required
                        >

                    </div>

                </div>

                <div class="form-group form-group-full">

                    <label>Message</label>

                    <textarea
                        name="message"
                        rows="7"
                        placeholder="Write your message here..."
                        required
                    ></textarea>

                </div>

                <button
                    type="submit"
                    class="btn btn-submit"
                    name="submit_contact_form"
                >
                    Send Message →
                </button>

            </form>

        </div>

    </div>

</section>