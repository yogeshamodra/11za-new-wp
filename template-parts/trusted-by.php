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
	'd2c-ecommerce'     => 'D2C and e-commerce brands',
	'education'         => 'Schools, institutes and ed-tech brands',
	'healthcare'        => 'Hospitals, clinics and healthcare brands',
	'jewellery-retail'  => 'Jewellers and retail brands',
	'manufacturing-b2b' => 'Manufacturers and B2B companies',
	'real-estate'       => 'Developers and real estate firms',
	'restaurants'       => 'Restaurants and food brands',
	'travel'            => 'Travel and tour companies',
);
$label = isset( $labels[ $industry ] ) ? $labels[ $industry ] : 'Businesses';
?>
<section class="re-trust-by" aria-label="Trusted by">
  <div class="container wrap">
    <p class="re-trust-eyebrow">Our customers</p>
    <h2 class="re-trust-lbl"><span><?php echo esc_html( $label ); ?></span> that trust 11ZA</h2>
    <ul class="re-trust-logos">
<?php while ( $q->have_posts() ) : $q->the_post(); ?>
      <li><?php the_post_thumbnail( 'medium', array( 'alt' => get_the_title(), 'loading' => 'lazy', 'width' => 96, 'height' => 96 ) ); ?></li>
<?php endwhile; wp_reset_postdata(); ?>
    </ul>
  </div>
</section>
