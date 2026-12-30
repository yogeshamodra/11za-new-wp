<?php
/**
 * "Trusted by" logo strip for solution pages.
 * Uses the blue-tick customers (post type "blue_tick", logo = featured image),
 * so logos are managed in one place in WP admin.
 * Only customers tagged with the page's industry (taxonomy "blue_tick_industry")
 * are shown. If none are tagged, the strip is not shown at all.
 * Args: industry (term slug, required), limit (default 8).
 */
$industry = isset( $args['industry'] ) ? sanitize_title( $args['industry'] ) : '';
if ( '' === $industry ) {
	return;
}
$limit = isset( $args['limit'] ) ? max( 1, (int) $args['limit'] ) : 8;
$q = new WP_Query( array(
	'post_type'      => 'blue_tick',
	'posts_per_page' => $limit,
	'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
	'meta_key'       => '_thumbnail_id',
	'no_found_rows'  => true,
	'tax_query'      => array(
		array(
			'taxonomy' => 'blue_tick_industry',
			'field'    => 'slug',
			'terms'    => $industry,
		),
	),
) );
if ( ! $q->have_posts() ) {
	return;
}
// Heading per industry; the generic line covers any industry not listed here.
$labels = array(
	'd2c-ecommerce'     => 'Leading D2C & E-commerce Brands',
	'education'         => 'Leading Education Brands',
	'healthcare'        => 'Leading Healthcare Brands',
	'jewellery-retail'  => 'Leading Jewellery & Retail Brands',
	'manufacturing-b2b' => 'Leading Manufacturing & B2B Brands',
	'real-estate'       => 'Leading Real Estate Brands',
	'restaurants'       => 'Leading Restaurant Brands',
	'travel'            => 'Leading Travel Brands',
);
$label = isset( $labels[ $industry ] ) ? $labels[ $industry ] : 'Leading Brands';
?>
<section class="re-trust-by" aria-label="Trusted by">
  <div class="container wrap">
    <p class="re-trust-eyebrow">Our customers</p>
    <h2 class="re-trust-lbl"><span class="re-trust-brands"><?php echo esc_html( $label ); ?></span> <span class="re-trust-verified">Verified on WhatsApp with 11za<svg class="re-trust-tick" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="#0095F6" d="M22.25 12c0-1.43-.88-2.67-2.19-3.34.46-1.39.2-2.9-.81-3.91s-2.52-1.27-3.91-.81C14.67 2.63 13.43 1.75 12 1.75s-2.67.88-3.34 2.19c-1.39-.46-2.9-.2-3.91.81s-1.27 2.52-.81 3.91C2.63 9.33 1.75 10.57 1.75 12s.88 2.67 2.19 3.34c-.46 1.39-.2 2.9.81 3.91s2.52 1.27 3.91.81c.67 1.31 1.91 2.19 3.34 2.19s2.67-.88 3.34-2.19c1.39.46 2.9.2 3.91-.81s1.27-2.52.81-3.91c1.31-.67 2.19-1.91 2.19-3.34z"/><path fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" d="M7.8 12.3l2.8 2.8 5.6-5.8"/></svg></span></h2>
    <ul class="re-trust-logos">
<?php while ( $q->have_posts() ) : $q->the_post(); ?>
      <li>
        <div class="re-trust-logo"><?php the_post_thumbnail( 'medium', array( 'alt' => get_the_title(), 'loading' => 'lazy', 'width' => 96, 'height' => 96 ) ); ?></div>
        <p class="re-trust-name"><?php echo esc_html( get_the_title() ); ?></p>
      </li>
<?php endwhile; wp_reset_postdata(); ?>
    </ul>
  </div>
</section>
