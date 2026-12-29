<?php
/**
 * Slim mid-page demo banner for solution pages (after "How a day looks").
 * Args: industry (lowercase wording, e.g. "real estate"), demo, wa.
 */
$a = wp_parse_args( $args ?? array(), array(
	'industry' => 'business',
	'demo'     => 'https://cal.com/11za-demo/30min',
	'wa'       => 'https://wa.me/919726654060',
) );
?>
<section class="re-mid">
  <div class="container wrap">
    <div class="re-mid-box">
      <div>
        <h2>Want to see this for your <?php echo esc_html( $a['industry'] ); ?> business?</h2>
        <p>Get a free 1-on-1 demo. We set it up around your leads and your team.</p>
      </div>
      <div class="re-mid-acts">
        <a class="btn btn-green" href="<?php echo esc_url( $a['demo'] ); ?>">Get a free demo →</a>
        <a class="btn btn-line" href="<?php echo esc_url( $a['wa'] ); ?>">Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>
