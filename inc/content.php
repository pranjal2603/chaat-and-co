
<?php
/**
 * Theme content management.
 * Products, categories, reviews and homepage section text.
 */


/* =========================================
   1. ADMIN PERMISSIONS
========================================= */

function chaatco_content_caps() {

    $cap = 'manage_options';

    $keys = array(
        'edit_post',
        'read_post',
        'delete_post',
        'edit_posts',
        'edit_others_posts',
        'publish_posts',
        'read_private_posts',
        'delete_posts',
        'delete_private_posts',
        'delete_published_posts',
        'delete_others_posts',
        'edit_private_posts',
        'edit_published_posts',
        'create_posts',
    );

    return array_fill_keys( $keys, $cap );

}


/* =========================================
   2. PRODUCTS, REVIEWS AND CATEGORIES
========================================= */

function chaatco_register_content_types() {

    register_post_type( 'chaatco_product', array(

        'labels' => array(
            'name'          => 'Products',
            'singular_name' => 'Product',
            'all_items'     => 'All Products',
            'add_new'       => 'Add Product',
            'add_new_item'  => 'Add New Product',
            'edit_item'     => 'Edit Product',
            'new_item'      => 'New Product',
            'search_items'  => 'Search Products',
            'not_found'     => 'No products yet.',
        ),

        'public'       => false,
        'capabilities' => chaatco_content_caps(),
        'show_ui'      => true,
        'show_in_menu' => 'chaatco-menu',
        'show_in_rest' => false,

        'supports' => array(
            'title',
            'thumbnail',
            'page-attributes',
        ),

    ) );


    register_post_type( 'chaatco_review', array(

        'labels' => array(
            'name'          => 'Reviews',
            'singular_name' => 'Review',
            'all_items'     => 'All Reviews',
            'add_new'       => 'Add Review',
            'add_new_item'  => 'Add New Review',
            'edit_item'     => 'Edit Review',
            'new_item'      => 'New Review',
            'search_items'  => 'Search Reviews',
            'not_found'     => 'No reviews yet.',
        ),

        'public'       => false,
        'capabilities' => chaatco_content_caps(),
        'show_ui'      => true,
        'show_in_menu' => 'chaatco-menu',
        'show_in_rest' => false,

        'supports' => array(
            'title',
            'page-attributes',
        ),

    ) );


    register_taxonomy(
        'chaatco_product_cat',
        array( 'chaatco_product' ),
        array(

            'labels' => array(
                'name'          => 'Product Categories',
                'singular_name' => 'Product Category',
                'menu_name'     => 'Categories',
                'all_items'     => 'All Categories',
                'add_new_item'  => 'Add New Category',
                'edit_item'     => 'Edit Category',
            ),

            'public'            => false,
            'show_ui'           => true,
            'show_in_menu'      => false,
            'show_admin_column' => true,
            'show_in_rest'      => false,
            'hierarchical'      => true,

            'capabilities' => array(
                'manage_terms' => 'manage_options',
                'edit_terms'   => 'manage_options',
                'delete_terms' => 'manage_options',
                'assign_terms' => 'manage_options',
            ),

        )
    );

}

add_action( 'init', 'chaatco_register_content_types' );


/* =========================================
   3. ADMIN TITLE PLACEHOLDERS
========================================= */

function chaatco_title_placeholder( $text, $post ) {

    if ( 'chaatco_product' === $post->post_type ) {
        return 'Product name';
    }

    if ( 'chaatco_review' === $post->post_type ) {
        return 'Customer name';
    }

    return $text;

}

add_filter( 'enter_title_here', 'chaatco_title_placeholder', 10, 2 );


/* =========================================
   4. CHAAT AND CO ADMIN MENU
========================================= */

function chaatco_admin_menu() {

    add_menu_page(
        'Website Content',
        'Website Content',
        'manage_options',
        'chaatco-menu',
        'chaatco_overview_page',
        'dashicons-store',
        26
    );

    add_submenu_page(
        'chaatco-menu',
        'Overview',
        'Overview',
        'manage_options',
        'chaatco-menu',
        'chaatco_overview_page'
    );

}

add_action( 'admin_menu', 'chaatco_admin_menu', 9 );


function chaatco_admin_menu_last() {

    add_submenu_page(
        'chaatco-menu',
        'Product Categories',
        'Categories',
        'manage_options',
        'edit-tags.php?taxonomy=chaatco_product_cat&post_type=chaatco_product'
    );

    add_submenu_page(
        'chaatco-menu',
        'Section Text',
        'Section Text',
        'manage_options',
        'chaatco-section-text',
        'chaatco_section_text_page'
    );

}

add_action( 'admin_menu', 'chaatco_admin_menu_last', 11 );


/* Keep the theme menu highlighted on category screen. */

function chaatco_tax_parent_file( $parent_file ) {

    $screen = get_current_screen();

    if ( $screen && 'chaatco_product_cat' === $screen->taxonomy ) {
        return 'chaatco-menu';
    }

    return $parent_file;

}

add_filter( 'parent_file', 'chaatco_tax_parent_file' );


function chaatco_tax_submenu_file( $submenu_file ) {

    $screen = get_current_screen();

    if ( $screen && 'chaatco_product_cat' === $screen->taxonomy ) {

        return 'edit-tags.php?taxonomy=chaatco_product_cat&post_type=chaatco_product';

    }

    return $submenu_file;

}

add_filter( 'submenu_file', 'chaatco_tax_submenu_file' );


/* =========================================
   5. CHAAT AND CO ADMIN DASHBOARD
========================================= */

function chaatco_overview_page() {

    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $products = wp_count_posts( 'chaatco_product' );
    $reviews  = wp_count_posts( 'chaatco_review' );

    $product_published = isset( $products->publish ) ? (int) $products->publish : 0;
    $product_drafts    = isset( $products->draft ) ? (int) $products->draft : 0;

    $review_published = isset( $reviews->publish ) ? (int) $reviews->publish : 0;
    $review_pending   = isset( $reviews->pending ) ? (int) $reviews->pending : 0;

    $categories = wp_count_terms( array(
        'taxonomy'   => 'chaatco_product_cat',
        'hide_empty' => false,
    ) );

    if ( is_wp_error( $categories ) ) {
        $categories = 0;
    }

    ?>

    <div class="wrap chaatco-dashboard">

        <style>
            .chaatco-dashboard {
                max-width: 1250px;
                margin-top: 25px;
            }

            .chaatco-dashboard *,
            .chaatco-dashboard *::before,
            .chaatco-dashboard *::after {
                box-sizing: border-box;
            }

            .chaatco-dash-header {
                position: relative;
                overflow: hidden;
                padding: 38px 42px;
                border-radius: 12px;
                background: linear-gradient(120deg, #121a2c, #1f2a44);
                color: #fff;
            }

            .chaatco-dash-header::after {
                content: "";
                position: absolute;
                width: 260px;
                height: 260px;
                right: -65px;
                top: -110px;
                border: 1px solid rgba(255,255,255,.13);
                border-radius: 50%;
                box-shadow: 0 0 0 35px rgba(255,255,255,.04),
                            0 0 0 70px rgba(255,255,255,.03);
            }

            .chaatco-dash-eyebrow {
                color: #ff9f1c;
                font-size: 11px;
                font-weight: 800;
                letter-spacing: 2px;
                text-transform: uppercase;
            }

            .chaatco-dash-header h1 {
                margin: 12px 0;
                color: #fff;
                font-family: Georgia, serif;
                font-size: 34px;
                font-weight: 600;
            }

            .chaatco-dash-header p {
                max-width: 550px;
                margin: 0;
                color: #dce2ff;
                font-size: 14px;
                line-height: 1.7;
            }

            .chaatco-dash-section {
                margin-top: 32px;
            }

            .chaatco-dash-section h2 {
                margin-bottom: 16px;
                color: #1f2a44;
                font-size: 18px;
            }

            .chaatco-dash-stats {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 18px;
                margin-top: 25px;
            }

            .chaatco-stat {
                padding: 23px;
                border: 1px solid #e5e8f2;
                border-radius: 9px;
                background: #fff;
                box-shadow: 0 3px 12px rgba(20,35,90,.04);
            }

            .chaatco-stat-label {
                display: block;
                color: #68708a;
                font-size: 13px;
                font-weight: 600;
            }

            .chaatco-stat-number {
                display: block;
                margin-top: 12px;
                color: #1f2a44;
                font-size: 32px;
                font-weight: 800;
                line-height: 1;
            }

            .chaatco-stat-note {
                display: block;
                margin-top: 10px;
                color: #9299aa;
                font-size: 12px;
            }

            .chaatco-dash-actions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }

            .chaatco-action-card {
                padding: 24px;
                border: 1px solid #e5e8f2;
                border-radius: 9px;
                background: #fff;
            }

            .chaatco-action-card h3 {
                margin: 0 0 9px;
                color: #1f2a44;
                font-size: 16px;
            }

            .chaatco-action-card p {
                margin: 0 0 18px;
                color: #68708a;
                font-size: 13px;
                line-height: 1.6;
            }

            .chaatco-action-links {
                display: flex;
                flex-wrap: wrap;
                gap: 9px;
            }

            .chaatco-dashboard .button-primary {
                border-color: #1f2a44;
                background: #1f2a44;
            }

            .chaatco-dashboard .button-primary:hover {
                border-color: #121a2c;
                background: #121a2c;
            }

            .chaatco-dash-footer {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 15px;
                margin-top: 30px;
                padding: 20px 0;
                border-top: 1px solid #e5e8f2;
                color: #7b8297;
                font-size: 12px;
            }

            @media (max-width: 1000px) {
                .chaatco-dash-stats {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 600px) {
                .chaatco-dash-header {
                    padding: 28px 23px;
                }

                .chaatco-dash-header h1 {
                    font-size: 27px;
                }

                .chaatco-dash-stats,
                .chaatco-dash-actions {
                    grid-template-columns: 1fr;
                }

                .chaatco-stat {
                    padding: 19px;
                }
            }
        </style>


        <!-- WELCOME HEADER -->

        <div class="chaatco-dash-header">

            <span class="chaatco-dash-eyebrow">
                Website Dashboard
            </span>

            <h1>Welcome to your website.</h1>

            <p>
                Manage your website content, products and customer reviews
                from one place.
            </p>

        </div>


        <!-- CONTENT SUMMARY -->

        <div class="chaatco-dash-section">

            <h2>Website Overview</h2>

            <div class="chaatco-dash-stats">

                <div class="chaatco-stat">

                    <span class="chaatco-stat-label">
                        Published Products
                    </span>

                    <strong class="chaatco-stat-number">
                        <?php echo esc_html( $product_published ); ?>
                    </strong>

                    <span class="chaatco-stat-note">
                        Visible on your website
                    </span>

                </div>


                <div class="chaatco-stat">

                    <span class="chaatco-stat-label">
                        Product Drafts
                    </span>

                    <strong class="chaatco-stat-number">
                        <?php echo esc_html( $product_drafts ); ?>
                    </strong>

                    <span class="chaatco-stat-note">
                        Products not yet published
                    </span>

                </div>


                <div class="chaatco-stat">

                    <span class="chaatco-stat-label">
                        Published Reviews
                    </span>

                    <strong class="chaatco-stat-number">
                        <?php echo esc_html( $review_published ); ?>
                    </strong>

                    <span class="chaatco-stat-note">
                        Visible on your website
                    </span>

                </div>


                <div class="chaatco-stat">

                    <span class="chaatco-stat-label">
                        Pending Reviews
                    </span>

                    <strong class="chaatco-stat-number">
                        <?php echo esc_html( $review_pending ); ?>
                    </strong>

                    <span class="chaatco-stat-note">
                        Waiting for approval
                    </span>

                </div>

            </div>

        </div>


        <!-- QUICK ACTIONS -->

        <div class="chaatco-dash-section">

            <h2>Manage Your Website</h2>

            <div class="chaatco-dash-actions">


                <!-- PRODUCTS -->

                <div class="chaatco-action-card">

                    <h3>Product Management</h3>

                    <p>
                        Add new products, update descriptions, change
                        pack details, upload photos and organise categories.
                    </p>

                    <div class="chaatco-action-links">

                        <a
                            class="button button-primary"
                            href="<?php echo esc_url( admin_url( 'post-new.php?post_type=chaatco_product' ) ); ?>"
                        >
                            + Add Product
                        </a>

                        <a
                            class="button"
                            href="<?php echo esc_url( admin_url( 'edit.php?post_type=chaatco_product' ) ); ?>"
                        >
                            Manage Products
                        </a>

                        <a
                            class="button"
                            href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=chaatco_product_cat&post_type=chaatco_product' ) ); ?>"
                        >
                            Categories
                        </a>

                    </div>

                </div>


                <!-- REVIEWS -->

                <div class="chaatco-action-card">

                    <h3>Customer Reviews</h3>

                    <p>
                        Add genuine customer reviews, edit existing
                        testimonials and approve submitted reviews
                        before displaying them.
                    </p>

                    <div class="chaatco-action-links">

                        <a
                            class="button button-primary"
                            href="<?php echo esc_url( admin_url( 'post-new.php?post_type=chaatco_review' ) ); ?>"
                        >
                            + Add Review
                        </a>

                        <a
                            class="button"
                            href="<?php echo esc_url( admin_url( 'edit.php?post_type=chaatco_review' ) ); ?>"
                        >
                            Manage Reviews
                        </a>

                    </div>

                </div>


                <!-- HOMEPAGE CONTENT -->

                <div class="chaatco-action-card">

                    <h3>Homepage Content</h3>

                    <p>
                        Update the headings and introductory text
                        displayed in the Products and Reviews sections.
                    </p>

                    <div class="chaatco-action-links">

                        <a
                            class="button button-primary"
                            href="<?php echo esc_url( admin_url( 'admin.php?page=chaatco-section-text' ) ); ?>"
                        >
                            Edit Section Text
                        </a>

                    </div>

                </div>


                <!-- WEBSITE -->

                <div class="chaatco-action-card">

                    <h3>Website Preview</h3>

                    <p>
                        Open your live website and check how your
                        products, reviews and content appear to visitors.
                    </p>

                    <div class="chaatco-action-links">

                        <a
                            class="button button-primary"
                            href="<?php echo esc_url( home_url( '/' ) ); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            View Website
                        </a>

                    </div>

                </div>

            </div>

        </div>


        <!-- FOOTER -->

        <div class="chaatco-dash-footer">

            <span>
                Chaat and Co · A fictional café story since 2020
            </span>

            <span>
                <?php echo esc_html( $categories ); ?> product categories
            </span>

        </div>

    </div>

    <?php

}

/* =========================================
   6. PRODUCT AND REVIEW META BOXES
========================================= */

function chaatco_add_meta_boxes() {

    add_meta_box(
        'chaatco_product_details',
        'Product details',
        'chaatco_product_box',
        'chaatco_product',
        'normal',
        'high'
    );

    add_meta_box(
        'chaatco_review_details',
        'Review details',
        'chaatco_review_box',
        'chaatco_review',
        'normal',
        'high'
    );

}

add_action( 'add_meta_boxes', 'chaatco_add_meta_boxes' );


/* Product fields. */

function chaatco_product_box( $post ) {

    wp_nonce_field( 'chaatco_save_meta', 'chaatco_meta_nonce' );

    $value = function ( $key ) use ( $post ) {
        return get_post_meta( $post->ID, $key, true );
    };

    ?>

    <p>
        <label for="chaatco_desc">
            <strong>Short description</strong>
        </label>

        <textarea
            id="chaatco_desc"
            name="_chaatco_desc"
            rows="3"
            class="widefat"
        ><?php echo esc_textarea( $value( '_chaatco_desc' ) ); ?></textarea>
    </p>


    <p>
        <label for="chaatco_pack">
            <strong>Pack size / price</strong>
        </label>

        <input
            id="chaatco_pack"
            type="text"
            name="_chaatco_pack"
            class="widefat"
            placeholder="Example: 100 g · ₹60"
            value="<?php echo esc_attr( $value( '_chaatco_pack' ) ); ?>"
        >
    </p>


    <p>
        <label for="chaatco_badge">
            <strong>Badge</strong>
        </label>

        <input
            id="chaatco_badge"
            type="text"
            name="_chaatco_badge"
            class="widefat"
            placeholder="Example: Bestseller, New"
            value="<?php echo esc_attr( $value( '_chaatco_badge' ) ); ?>"
        >
    </p>


    <p>
        <label for="chaatco_link">
            <strong>Button link</strong>
        </label>

        <input
            id="chaatco_link"
            type="url"
            name="_chaatco_link"
            class="widefat"
            placeholder="https://"
            value="<?php echo esc_attr( $value( '_chaatco_link' ) ); ?>"
        >
    </p>


    <p class="description">
        Upload the product photo using Featured Image in the right-hand column.
    </p>

    <?php

}


/* Review fields. */

function chaatco_review_box( $post ) {

    wp_nonce_field( 'chaatco_save_meta', 'chaatco_meta_nonce' );

    $text = get_post_meta( $post->ID, '_chaatco_review_text', true );

    $who = get_post_meta( $post->ID, '_chaatco_reviewer_meta', true );

    $rating = (int) get_post_meta( $post->ID, '_chaatco_rating', true );

    $rating = $rating ? $rating : 5;

    ?>

    <p>
        <label for="chaatco_review_text">
            <strong>Review</strong>
        </label>

        <textarea
            id="chaatco_review_text"
            name="_chaatco_review_text"
            rows="5"
            class="widefat"
        ><?php echo esc_textarea( $text ); ?></textarea>
    </p>


    <p>
        <label for="chaatco_reviewer_meta">
            <strong>City or role</strong>
        </label>

        <input
            id="chaatco_reviewer_meta"
            type="text"
            name="_chaatco_reviewer_meta"
            class="widefat"
            value="<?php echo esc_attr( $who ); ?>"
        >
    </p>


    <p>
        <label for="chaatco_rating">
            <strong>Rating</strong>
        </label>

        <select id="chaatco_rating" name="_chaatco_rating">

            <?php for ( $i = 5; $i >= 1; $i-- ) : ?>

                <option
                    value="<?php echo (int) $i; ?>"
                    <?php selected( $rating, $i ); ?>
                >
                    <?php echo (int) $i; ?> stars
                </option>

            <?php endfor; ?>

        </select>
    </p>

    <p class="description">
        Only add genuine customer reviews.
    </p>

    <?php

}


/* =========================================
   7. SAVE PRODUCT AND REVIEW DATA
========================================= */

function chaatco_save_meta( $post_id ) {

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if (
        ! isset( $_POST['chaatco_meta_nonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field( wp_unslash( $_POST['chaatco_meta_nonce'] ) ),
            'chaatco_save_meta'
        )
    ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $fields = array(

        'chaatco_product' => array(
            '_chaatco_desc'  => 'textarea',
            '_chaatco_pack'  => 'text',
            '_chaatco_badge' => 'text',
            '_chaatco_link'  => 'url',
        ),

        'chaatco_review' => array(
            '_chaatco_review_text'   => 'textarea',
            '_chaatco_reviewer_meta' => 'text',
            '_chaatco_rating'        => 'rating',
        ),

    );

    $type = get_post_type( $post_id );

    if ( ! isset( $fields[ $type ] ) ) {
        return;
    }

    foreach ( $fields[ $type ] as $key => $kind ) {

        $raw = isset( $_POST[ $key ] )
            ? wp_unslash( $_POST[ $key ] )
            : '';

        if ( 'textarea' === $kind ) {

            $value = sanitize_textarea_field( $raw );

        } elseif ( 'url' === $kind ) {

            $value = esc_url_raw( $raw );

        } elseif ( 'rating' === $kind ) {

            $value = min( 5, max( 1, absint( $raw ) ) );

        } else {

            $value = sanitize_text_field( $raw );

        }

        update_post_meta( $post_id, $key, $value );

    }

}

add_action( 'save_post', 'chaatco_save_meta' );


/* =========================================
   8. PRODUCT ADMIN TABLE COLUMNS
========================================= */

function chaatco_product_columns( $cols ) {

    return array(
        'cb'    => $cols['cb'],
        'image' => 'Photo',
        'title' => 'Product',
        'pack'  => 'Pack / price',
        'order' => 'Order',
        'date'  => 'Date',
    );

}

add_filter(
    'manage_chaatco_product_posts_columns',
    'chaatco_product_columns'
);


function chaatco_product_column_content( $col, $post_id ) {

    if ( 'image' === $col ) {

        echo get_the_post_thumbnail( $post_id, array( 56, 56 ) );

    } elseif ( 'pack' === $col ) {

        echo esc_html(
            get_post_meta( $post_id, '_chaatco_pack', true )
        );

    } elseif ( 'order' === $col ) {

        echo (int) get_post_field( 'menu_order', $post_id );

    }

}

add_action(
    'manage_chaatco_product_posts_custom_column',
    'chaatco_product_column_content',
    10,
    2
);


/* =========================================
   9. REVIEW ADMIN TABLE COLUMNS
========================================= */

function chaatco_review_columns( $cols ) {

    return array(
        'cb'     => $cols['cb'],
        'title'  => 'Customer',
        'rating' => 'Rating',
        'review' => 'Review',
        'order'  => 'Order',
        'date'   => 'Date',
    );

}

add_filter(
    'manage_chaatco_review_posts_columns',
    'chaatco_review_columns'
);


function chaatco_review_column_content( $col, $post_id ) {

    if ( 'rating' === $col ) {

        echo esc_html(
            str_repeat(
                '★',
                (int) get_post_meta( $post_id, '_chaatco_rating', true )
            )
        );

    } elseif ( 'review' === $col ) {

        echo esc_html(
            wp_trim_words(
                get_post_meta( $post_id, '_chaatco_review_text', true ),
                16
            )
        );

    } elseif ( 'order' === $col ) {

        echo (int) get_post_field( 'menu_order', $post_id );

    }

}

add_action(
    'manage_chaatco_review_posts_custom_column',
    'chaatco_review_column_content',
    10,
    2
);


/* =========================================
   10. HOMEPAGE SECTION TEXT SETTINGS
========================================= */

function chaatco_section_text_fields() {

    return array(

        'products_eyebrow' => array(
            'Products: small label',
            'Our products',
            'text'
        ),

        'products_title' => array(
            'Products: heading',
            'Taste of Pune,',
            'text'
        ),

        'products_title_em' => array(
            'Products: heading second line',
            'packed for your kitchen.',
            'text'
        ),

        'products_intro' => array(
            'Products: intro text',
            'Ready-to-use masalas and chutneys for familiar flavours at home.',
            'textarea'
        ),

        'reviews_eyebrow' => array(
            'Reviews: small label',
            'Customer reviews',
            'text'
        ),

        'reviews_title' => array(
            'Reviews: heading',
            'Loved by our',
            'text'
        ),

        'reviews_title_em' => array(
            'Reviews: heading second line',
            'customers.',
            'text'
        ),

        'reviews_intro' => array(
            'Reviews: intro text',
            'A few kind words from people who enjoy these street-food favourites.',
            'textarea'
        ),

    );

}


function chaatco_section_text( $key ) {

    $fields = chaatco_section_text_fields();

    $saved = get_option( 'chaatco_section_text', array() );

    if ( isset( $saved[ $key ] ) && '' !== $saved[ $key ] ) {
        return $saved[ $key ];
    }

    return isset( $fields[ $key ] )
        ? $fields[ $key ][1]
        : '';

}


function chaatco_sanitize_section_text( $input ) {

    $clean = array();

    foreach ( chaatco_section_text_fields() as $key => $field ) {

        $value = isset( $input[ $key ] )
            ? $input[ $key ]
            : '';

        $clean[ $key ] = 'textarea' === $field[2]
            ? sanitize_textarea_field( $value )
            : sanitize_text_field( $value );

    }

    return $clean;

}


function chaatco_register_settings() {

    register_setting(
        'chaatco_section_text_group',
        'chaatco_section_text',
        array(
            'sanitize_callback' => 'chaatco_sanitize_section_text',
        )
    );

}

add_action( 'admin_init', 'chaatco_register_settings' );


function chaatco_section_text_page() {

    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    settings_errors();

    $saved = get_option( 'chaatco_section_text', array() );

    ?>

    <div class="wrap">

        <h1>Section text</h1>

        <p>
            Edit the headings shown above the Products and Reviews sections.
        </p>

        <form method="post" action="options.php">

            <?php settings_fields( 'chaatco_section_text_group' ); ?>

            <table class="form-table">

                <?php foreach ( chaatco_section_text_fields() as $key => $field ) : ?>

                    <tr>

                        <th scope="row">

                            <label for="st_<?php echo esc_attr( $key ); ?>">
                                <?php echo esc_html( $field[0] ); ?>
                            </label>

                        </th>

                        <td>

                            <?php if ( 'textarea' === $field[2] ) : ?>

                                <textarea
                                    id="st_<?php echo esc_attr( $key ); ?>"
                                    name="chaatco_section_text[<?php echo esc_attr( $key ); ?>]"
                                    rows="3"
                                    class="large-text"
                                    placeholder="<?php echo esc_attr( $field[1] ); ?>"
                                ><?php echo esc_textarea( isset( $saved[ $key ] ) ? $saved[ $key ] : '' ); ?></textarea>

                            <?php else : ?>

                                <input
                                    id="st_<?php echo esc_attr( $key ); ?>"
                                    type="text"
                                    name="chaatco_section_text[<?php echo esc_attr( $key ); ?>]"
                                    class="regular-text"
                                    placeholder="<?php echo esc_attr( $field[1] ); ?>"
                                    value="<?php echo esc_attr( isset( $saved[ $key ] ) ? $saved[ $key ] : '' ); ?>"
                                >

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </table>

            <?php submit_button( 'Save changes' ); ?>

        </form>

    </div>

    <?php

}


/* =========================================
   11. DEFAULT PRODUCTS
========================================= */

function chaatco_default_products() {

    $base = get_template_directory_uri() . '/assets/img/';

    $list = array(

        array(
            'Bombay Bhel Crunch',
            'demo-bombay-bhel.svg',
            'A fictional bhel-inspired snack mix imagined for a bright, crunchy chaat break.',
            'Sample pack - 180 g',
            'Demo Chaat'
        ),

        array(
            'Pani Puri Pop Kit',
            'demo-pani-puri-pop.svg',
            'A playful pani puri serving idea with a tangy, herb-forward flavour direction.',
            'Sample kit - 12 puris',
            'Demo Chaat'
        ),

        array(
            'Misal Morning Masala',
            'demo-misal-morning.svg',
            'A fictional warming spice blend concept inspired by a lively misal breakfast.',
            'Sample pack - 100 g',
            'Demo Masala'
        ),

        array(
            'Tamarind Tango Chutney',
            'demo-tamarind-tango.svg',
            'A sweet-sour tamarind chutney idea imagined for drizzling over fresh chaat.',
            'Sample bottle - 200 ml',
            'Demo Chutney'
        ),

        array(
            'Sev Puri Snap Kit',
            'demo-sev-puri-snap.svg',
            'A colourful sev puri kit concept built around crisp textures and bright chutney notes.',
            'Sample kit - 8 puris',
            'Demo Chaat'
        ),

        array(
            'Kaccha Mango Chaat Sprinkle',
            'demo-mango-masala.svg',
            'A fictional tangy mango sprinkle concept for fruit, bhel and other snack plates.',
            'Sample shaker - 75 g',
            'Demo Masala'
        ),

    );

    $out = array();

    foreach ( $list as $product ) {

        $out[] = array(

            'name'     => $product[0],
            'desc'     => $product[2],
            'pack'     => $product[3],
            'badge'    => 'SAMPLE DATA',
            'link'     => '',
            'img'      => $base . rawurlencode( $product[1] ),
            'cat'      => $product[4],
            'cat_slug' => sanitize_title( $product[4] ),
            'sample'   => true,

        );

    }

    return $out;

}


/* =========================================
   12. GET PRODUCTS FOR THE WEBSITE
========================================= */

function chaatco_get_products( $limit = 60 ) {

    $posts = get_posts( array(

        'post_type'        => 'chaatco_product',
        'numberposts'      => $limit,
        'post_status'      => 'publish',
        'orderby'          => array(
            'menu_order' => 'ASC',
            'title'      => 'ASC',
        ),
        'suppress_filters' => false,

    ) );

    if ( ! $posts ) {
        return array_slice(
            chaatco_default_products(),
            0,
            $limit
        );
    }

    $out = array();

    foreach ( $posts as $post ) {

        $terms = get_the_terms(
            $post->ID,
            'chaatco_product_cat'
        );

        $term = (
            $terms &&
            ! is_wp_error( $terms )
        ) ? reset( $terms ) : null;

        $image = get_the_post_thumbnail_url( $post, 'large' );
        if ( ! $image ) {
            $demo_image = get_post_meta( $post->ID, '_chaatco_demo_image', true );
            $image      = $demo_image
                ? get_template_directory_uri() . '/assets/img/' . rawurlencode( basename( $demo_image ) )
                : '';
        }

        $out[] = array(

            'name' => get_the_title( $post ),

            'desc' => get_post_meta(
                $post->ID,
                '_chaatco_desc',
                true
            ),

            'pack' => get_post_meta(
                $post->ID,
                '_chaatco_pack',
                true
            ),

            'badge' => get_post_meta(
                $post->ID,
                '_chaatco_badge',
                true
            ),

            'link' => get_post_meta(
                $post->ID,
                '_chaatco_link',
                true
            ),

            'img' => $image,

            'cat' => $term ? $term->name : '',

            'cat_slug' => $term ? $term->slug : '',

            'sample' => false,

        );

    }

    return $out;

}


/* =========================================
   13. GET CUSTOMER REVIEWS
========================================= */

function chaatco_get_reviews() {

    $posts = get_posts( array(

        'post_type'        => 'chaatco_review',
        'numberposts'      => 12,
        'post_status'      => 'publish',
        'orderby'          => array(
            'menu_order' => 'ASC',
            'date'       => 'DESC',
        ),
        'suppress_filters' => false,

    ) );

    $out = array();

    foreach ( $posts as $post ) {

        $text = get_post_meta(
            $post->ID,
            '_chaatco_review_text',
            true
        );

        if ( '' === $text ) {
            continue;
        }

        $rating = (int) get_post_meta(
            $post->ID,
            '_chaatco_rating',
            true
        );

        $out[] = array(

            'name' => get_the_title( $post ),

            'text' => $text,

            'who' => get_post_meta(
                $post->ID,
                '_chaatco_reviewer_meta',
                true
            ),

            'rating' => $rating
                ? min( 5, $rating )
                : 5,

        );

    }

    return $out;

}



/* =========================================
   14. CUSTOMER REVIEW SUBMISSION
========================================= */

/**
 * Redirect customers back to the homepage review section.
 */
function chaatco_review_redirect( $status ) {

    $redirect_url = wp_get_referer();

    if ( ! $redirect_url ) {
        $redirect_url = home_url( '/' );
    }

    $redirect_url = remove_query_arg(
        'review_status',
        $redirect_url
    );

    $redirect_url = add_query_arg(
        'review_status',
        $status,
        $redirect_url
    );

    wp_safe_redirect( $redirect_url . '#customer-reviews' );
    exit;

}


/**
 * Handle customer review submissions.
 */
function chaatco_handle_review_submission() {

    if (
        ! isset( $_POST['chaatco_review_nonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field(
                wp_unslash( $_POST['chaatco_review_nonce'] )
            ),
            'chaatco_submit_review'
        )
    ) {
        chaatco_review_redirect( 'error' );
    }

    /*
     * Honeypot spam protection.
     * Real customers should leave this field empty.
     */
    if (
        ! empty( $_POST['chaatco_website'] )
    ) {
        chaatco_review_redirect( 'submitted' );
    }

    $name = isset( $_POST['chaatco_customer_name'] )
        ? sanitize_text_field(
            wp_unslash( $_POST['chaatco_customer_name'] )
        )
        : '';

    $city = isset( $_POST['chaatco_customer_city'] )
        ? sanitize_text_field(
            wp_unslash( $_POST['chaatco_customer_city'] )
        )
        : '';

    $review = isset( $_POST['chaatco_customer_review'] )
        ? sanitize_textarea_field(
            wp_unslash( $_POST['chaatco_customer_review'] )
        )
        : '';

    $rating = isset( $_POST['chaatco_customer_rating'] )
        ? absint( $_POST['chaatco_customer_rating'] )
        : 0;

    /*
     * Validate customer input.
     */
    if (
        '' === $name ||
        '' === $review ||
        strlen( $name ) > 80 ||
        strlen( $city ) > 100 ||
        strlen( $review ) < 10 ||
        strlen( $review ) > 1500 ||
        $rating < 1 ||
        $rating > 5
    ) {
        chaatco_review_redirect( 'error' );
    }

    /*
     * Save as PENDING.
     * Admin must approve before the review appears publicly.
     */
    $review_id = wp_insert_post(
        array(
            'post_type'    => 'chaatco_review',
            'post_status'  => 'pending',
            'post_title'   => $name,
            'post_content' => $review,
            'meta_input'   => array(
                '_chaatco_review_text'   => $review,
                '_chaatco_reviewer_meta' => $city,
                '_chaatco_rating'        => $rating,
            ),
        ),
        true
    );

    if ( is_wp_error( $review_id ) || ! $review_id ) {
        chaatco_review_redirect( 'error' );
    }

    chaatco_review_redirect( 'submitted' );

}

add_action(
    'admin_post_nopriv_chaatco_submit_review',
    'chaatco_handle_review_submission'
);

add_action(
    'admin_post_chaatco_submit_review',
    'chaatco_handle_review_submission'
);
