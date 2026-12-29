<?php
/**
 * Shared closing CTA banner (product + solution pages).
 *
 * Renders: "<prefix> <em>NAME</em> <suffix>"  (NAME is green via .final h2 em)
 *
 * Args (all optional):
 *   prefix  default "See"
 *   name    default = current page title. Pass it when the title is not
 *           the right wording for the banner (e.g. "D2C & e-commerce").
 *   suffix  default "on your own use case."  (use "." for solution pages)
 *   text, btn, demo, wa  copy and links, defaults below.
 */
$a = wp_parse_args( $args ?? array(), array(
	'prefix' => 'See',
	'name'   => '',
	'suffix' => 'on your own use case.',
	'text'   => 'Book a 1-on-1 demo and we will show it with your business in mind.',
	'btn'    => 'Book a 1-on-1 demo →',
	'demo'   => 'https://cal.com/11za-demo/30min',
	'wa'     => 'https://wa.me/919726654060',
) );
if ( '' === $a['name'] ) {
	$a['name'] = get_the_title();
}
$glue = preg_match( '/^[.,!?]/', $a['suffix'] ) ? '' : ' ';
?>
<section class="pr-sec pr-cta">
  <div class="container wrap">
    <div class="final">
      <div style="position:relative;z-index:1">
        <h2><?php echo esc_html( $a['prefix'] ); ?> <em><?php echo esc_html( html_entity_decode( $a['name'] ) ); ?></em><?php echo $glue . esc_html( $a['suffix'] ); ?></h2>
        <p><?php echo esc_html( $a['text'] ); ?></p>
        <div class="hero-ctas" style="justify-content:flex-start">
          <a class="btn btn-green" href="<?php echo esc_url( $a['demo'] ); ?>"><?php echo esc_html( $a['btn'] ); ?></a>
          <a class="btn btn-line" href="<?php echo esc_url( $a['wa'] ); ?>">Chat on WhatsApp</a>
        </div>
      </div>
    </div>
  </div>
</section>
