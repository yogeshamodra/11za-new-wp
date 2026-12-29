<?php
/**
 * Pricing block shared by all solution pages.
 * Args (optional): demo (cal.com link), pricing_url.
 */
$a = wp_parse_args( $args ?? array(), array(
	'demo'        => 'https://cal.com/11za-demo/30min',
	'pricing_url' => home_url( '/pricing/' ),
) );
?>
<section class="re-sec re-price-sec">
  <div class="container wrap">
    <div class="re-price re-r zoom">
      <div class="re-price-copy">
        <span class="eyebrow">Pricing</span>
        <h2>Simple plans, full platform.</h2>
        <p>Every plan includes the full 11za platform. Meta’s WhatsApp message charges are billed separately, at cost.</p>
        <div class="re-price-acts">
          <a class="btn btn-green" href="<?php echo esc_url( $a['demo'] ); ?>">Book a demo →</a>
          <a class="re-ghost" href="<?php echo esc_url( $a['pricing_url'] ); ?>">See all pricing →</a>
        </div>
      </div>
      <ul class="re-price-plans">
        <li><span class="re-plan-name">Half yearly</span><b>₹10,000<small> + GST</small></b><span>6 months</span></li>
        <li><span class="re-plan-name">Yearly</span><b>₹15,000<small> + GST</small></b><span>About ₹1,250 per month</span></li>
      </ul>
    </div>
  </div>
</section>
