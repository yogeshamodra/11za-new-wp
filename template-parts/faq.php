<?php
/**
 * FAQ section for product, solution and integrations pages. Arg: class (default "pr-sec pr-soft"; product pages pass "pr-sec").
 * Content comes from inc/page-faqs.php (keyed by this page's template), the same
 * source the FAQPage schema in <head> uses. Renders nothing if the page has no FAQ.
 */
$cls  = isset( $args['class'] ) ? $args['class'] : 'pr-sec pr-soft';
$faqs = za_page_faqs();
if ( ! $faqs ) {
	return;
}
?>
<section class="<?php echo esc_attr( $cls ); ?>">
  <div class="container wrap">
    <div class="head center"><span class="eyebrow">FAQ</span><h2>Questions, answered.</h2></div>
    <div class="faq">
<?php foreach ( $faqs as $f ) : ?>
      <details><summary><?php echo esc_html( $f[0] ); ?></summary><p><?php echo wp_kses( $f[1], array( 'a' => array( 'href' => array(), 'target' => array(), 'rel' => array() ) ) ); ?></p></details>
<?php endforeach; ?>
    </div>
  </div>
</section>
