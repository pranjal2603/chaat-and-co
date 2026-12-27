<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#1f2a44">
<?php if ( is_front_page() ) : ?>
	<meta name="description" content="<?php echo esc_attr__( 'Chaat and Co is a fictional Indian street-food café concept celebrating desi chaat, bhel and pani puri, made fresh since 2020.', 'chaatco' ); ?>">
<?php endif; ?>
<script>document.documentElement.className += ' js'; try { if ( sessionStorage.getItem( 'chaatcoBar' ) === '1' ) { document.documentElement.className += ' no-topbar'; } } catch ( e ) {}</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="topbar" id="topbar" role="region" aria-label="<?php esc_attr_e( 'Franchise announcement', 'chaatco' ); ?>">
	<p class="topbar__text">
		<span class="topbar__tag"><?php esc_html_e( 'Concept showcase', 'chaatco' ); ?></span>
		<span class="topbar__msg"><?php esc_html_e( 'Discover Chaat and Co — Desi chaat, made fresh.', 'chaatco' ); ?></span>
	</p>
	<a class="topbar__link" href="<?php echo esc_url( chaatco_enquire_url() ); ?>"><?php esc_html_e( 'Explore Franchise Opportunities', 'chaatco' ); ?> &rarr;</a>
	<button class="topbar__close" type="button" aria-label="<?php esc_attr_e( 'Close announcement', 'chaatco' ); ?>">&times;</button>
</div>

<header class="site-header">
	<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<img class="brand-logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/chaatco-logo.svg' ); ?>" alt="Chaat and Co logo" width="54" height="54">
		<span class="brand-text">
			<strong>Chaat &amp; Co.</strong>
			<small>Desi chaat, made fresh</small>
		</span>
	</a>

	<nav id="menu-panel" class="menu-panel" aria-label="<?php esc_attr_e( 'Primary navigation', 'chaatco' ); ?>" hidden>
		<ul class="menu-links">

			<li>
				<a href="<?php echo esc_url( home_url( '/#home' ) ); ?>">
					<?php esc_html_e( 'Home', 'chaatco' ); ?>
				</a>
			</li>

			<li>
				<a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">
					<?php esc_html_e( 'About us', 'chaatco' ); ?>
				</a>
			</li>

			<li>
				<a href="<?php echo esc_url( home_url( '/#journey' ) ); ?>">
					<?php esc_html_e( 'Our journey', 'chaatco' ); ?>
				</a>
			</li>

			<li<?php echo is_page( 'products' ) ? ' class="is-current"' : ''; ?>>
				<a href="<?php echo esc_url( chaatco_products_url() ); ?>">
					<?php esc_html_e( 'Our products', 'chaatco' ); ?>
				</a>
			</li>

			<li class="has-sub<?php echo chaatco_is_franchise_section() ? ' is-current' : ''; ?>">
				<a href="<?php echo esc_url( chaatco_franchise_url() ); ?>">
					<?php esc_html_e( 'Franchise', 'chaatco' ); ?>
				</a>

				<ul class="sub-menu">
					<li>
						<a href="<?php echo esc_url( chaatco_franchise_url() ); ?>">
							<strong><?php esc_html_e( 'Franchise overview', 'chaatco' ); ?></strong>
							<small><?php esc_html_e( 'All formats and enquiry', 'chaatco' ); ?></small>
						</a>
					</li>

					<?php foreach ( chaatco_get_franchise_models() as $model_index => $nav_model ) : ?>
						<li>
							<a href="<?php echo esc_url( chaatco_franchise_url( $nav_model['slug'] ) ); ?>">
								<strong><?php echo 0 === $model_index ? esc_html__( 'Express format', 'chaatco' ) : esc_html( $nav_model['name'] ); ?></strong>
								<small><?php esc_html_e( 'Explore this format', 'chaatco' ); ?></small>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</li>

			<li class="menu-cta">
				<a href="<?php echo esc_url( chaatco_enquire_url() ); ?>">
					<?php esc_html_e( 'Franchise enquiry', 'chaatco' ); ?>
				</a>
			</li>

		</ul>
	</nav>

	<button class="menu-btn" type="button" aria-expanded="false" aria-controls="menu-panel">
		<span class="bars" aria-hidden="true"></span><span class="menu-btn-label"><?php esc_html_e( 'Menu', 'chaatco' ); ?></span>
	</button>
</header>
<div class="zigzag"></div>

<main id="primary" class="site-main">
