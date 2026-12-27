
</main>

<footer class="site-footer">

    <div class="footer-main">

        <!-- LEFT COLUMN: CONTACT -->
        <div class="footer-column footer-contact">

            <span class="footer-eyebrow">GET IN TOUCH</span>

            <h2>Explore <span>the story.</span></h2>

            <p class="footer-brand-name">
                Chaat and Co — Desi chaat, made fresh
            </p>

            <div class="footer-contact-person">
                <strong>Restaurant concept</strong>
                <span>A fictional Indian street-food experience.</span>
            </div>

            <div class="footer-detail">
                <span class="footer-detail-label">CONTACT</span>
                <p>Contact details coming soon.</p>
            </div>

        </div>


        <!-- MIDDLE COLUMN: QUICK LINKS -->
        <div class="footer-column footer-navigation">

            <span class="footer-eyebrow">EXPLORE CHAAT &amp; CO.</span>

            <h3>Quick Links</h3>

            <ul class="footer-links">

                <li>
                    <a href="<?php echo esc_url( home_url( '/#home' ) ); ?>">
                        Home
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">
                        About Us
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( home_url( '/#journey' ) ); ?>">
                        Our Journey
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( chaatco_products_url() ); ?>">
                        Our Products
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( chaatco_franchise_url() ); ?>">
                        Franchise Overview
                    </a>
                </li>

                <?php foreach ( chaatco_get_franchise_models() as $model_index => $footer_model ) : ?>
                    <li>
                        <a href="<?php echo esc_url( chaatco_franchise_url( $footer_model['slug'] ) ); ?>">
                            <?php echo 0 === $model_index ? esc_html__( 'Express format', 'chaatco' ) : esc_html( $footer_model['name'] ); ?>
                        </a>
                    </li>
                <?php endforeach; ?>

                <li>
                    <a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>">
                        FAQs
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( chaatco_enquire_url() ); ?>">
                        Contact Us
                    </a>
                </li>

                <li>
                    <a href="<?php echo esc_url( chaatco_enquire_url() ); ?>">
                        Franchise Enquiry
                    </a>
                </li>

            </ul>

        </div>


        <!-- RIGHT COLUMN: CONCEPT -->
        <div class="footer-column footer-location">

            <span class="footer-eyebrow">THE EXPERIENCE</span>

            <h3>Our Concept</h3>

            <p class="footer-location-address">
                A fictional 2020 café story celebrating bhel, pani puri and desi chaat.
            </p>

            <div class="footer-map">
                <iframe
                    src="<?php echo esc_url( 'https://www.google.com/maps?q=Pune%2C%20Maharashtra&output=embed' ); ?>"
                    title="Map showing Pune, Maharashtra"
                    loading="lazy"
                ></iframe>
            </div>

        </div>

    </div>


    <!-- FOOTER BOTTOM -->
    <div class="footer-bottom">

    <p>
        &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
        Chaat and Co — Concept project · Fictional Indian street-food concept created in 2020.
    </p>

    <div class="footer-bottom-right">

        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
            Chaat & Co.
        </a>

    </div>

</div>

</footer>


<!-- FLOATING ACTION BUTTONS -->
<div class="fab">

    <a class="fab-enquire" href="<?php echo esc_url( chaatco_enquire_url() ); ?>">
        <?php echo chaatco_icon( 'spark', 18 ); ?>
        <span class="fab-long">
            <?php esc_html_e( 'Start franchise enquiry', 'chaatco' ); ?>
        </span>
        <span class="fab-short">
            <?php esc_html_e( 'Enquire', 'chaatco' ); ?>
        </span>
    </a>

</div>

<?php wp_footer(); ?>
</body>
</html>
