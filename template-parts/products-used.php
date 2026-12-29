<?php
/**
 * "Products used" row for solution pages: links to the matching product pages.
 * Args: items = array of keys from the map below, in display order.
 * Links are looked up by page template, so they follow whatever slug the page has in WP admin.
 */
$map = array(
	'inbox'        => array( 'Shared team inbox',       'products/template-team-inbox.php', '/shared-team-inbox/' ),
	'broadcasts'   => array( 'Broadcast campaigns',     'products/template-broadcasts.php', '/broadcast-campaigns/' ),
	'chatbot'      => array( 'Chatbot',                 'products/template-chatbot.php',    '/chatbot-flow-builder/' ),
	'ai-calls'     => array( 'AI Calls',                'products/template-ai-calls.php',   '/ai-calls/' ),
	'shopify'      => array( 'Shopify & WooCommerce',   'products/template-shopify.php',    '/shopify-woocommerce/' ),
	'integrations' => array( 'Integrations',            'template-integrations.php',        '/integrations-api/' ),
);
$items = isset( $args['items'] ) ? (array) $args['items'] : array();
$label_override = isset( $args['labels'] ) ? (array) $args['labels'] : array();
if ( ! $items ) {
	return;
}
?>
<section class="re-used" aria-label="Products used">
  <div class="container wrap">
    <div class="re-used-box">
      <span class="re-used-lbl">Products used</span>
      <ul>
<?php foreach ( $items as $key ) :
	if ( ! isset( $map[ $key ] ) ) {
		continue;
	}
	$label = isset( $label_override[ $key ] ) ? $label_override[ $key ] : $map[ $key ][0];
	?>
        <li><a href="<?php echo esc_url( za_url_by_template( $map[ $key ][1], $map[ $key ][2] ) ); ?>"><?php echo esc_html( $label ); ?> <span aria-hidden="true">→</span></a></li>
<?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
