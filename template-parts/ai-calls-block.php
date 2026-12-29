<?php
/**
 * Small "AI Calls" block with the industry's sample call (same audio as the AI Calls page).
 * Args: industry = real-estate | education | clinics | d2c
 */
$clips = array(
	'real-estate' => array(
		'label' => 'Real estate', 'file' => 'audio/ai-voice-real-estate.mp3', 'dur' => '2:47',
		'title' => 'Call every new lead in seconds',
		'lines' => array( array( 'AI', 'Which area are you looking in, and what budget?' ), array( 'Lead', 'Vesu, around 80 lakhs, 2 BHK.' ), array( 'AI', 'Shall I book a site visit for Saturday, 11 AM?' ) ),
	),
	'education'   => array(
		'label' => 'Education & coaching', 'file' => 'audio/ai-voice-education.wav', 'dur' => '0:34',
		'title' => 'Follow up every admission enquiry by call',
		'lines' => array( array( 'AI', 'Which course are you interested in, and which batch timing suits you?' ), array( 'Lead', 'JEE, evening batch.' ), array( 'AI', 'I have booked your demo class for Sunday, 10 AM.' ) ),
	),
	'clinics'     => array(
		'label' => 'Clinics & hospitals', 'file' => 'audio/Sakhiya%20Skin%20Clinic.wav', 'dur' => '5:02',
		'title' => 'Confirm appointments without calling',
		'lines' => array( array( 'AI', 'Confirming Dr. Shah, tomorrow at 5 PM. Is that right?' ), array( 'Lead', 'Yes, please.' ), array( 'AI', 'Booked. You will get a WhatsApp reminder before your visit.' ) ),
	),
	'd2c'         => array(
		'label' => 'D2C & e-commerce', 'file' => 'audio/ai-voice-d2c-ecommerce.wav', 'dur' => '0:31',
		'title' => 'Confirm COD orders with a quick call',
		'lines' => array( array( 'AI', 'Hi Neha, confirming your COD order of Rs. 1,499. Is the address correct?' ), array( 'Lead', 'Yes, deliver to Adajan.' ), array( 'AI', 'Thank you, your order is confirmed and will ship today.' ) ),
	),
);
$k = isset( $args['industry'] ) ? $args['industry'] : '';
if ( ! isset( $clips[ $k ] ) ) {
	return;
}
$c        = $clips[ $k ];
$audio_url = za_asset( $c['file'] );
$text      = 'An AI voice agent calls, asks your questions and books the next step. Then 11za confirms it on WhatsApp.';
$page_url = za_url_by_template( 'products/template-ai-calls.php', '/ai-calls/' );
?>
<section class="re-aic">
  <div class="container wrap">
    <div class="re-aic-box">
      <div class="re-aic-copy">
        <span class="eyebrow">AI Calls</span>
        <h2><?php echo esc_html( $c['title'] ); ?></h2>
        <p><?php echo esc_html( $text ); ?></p>
        <a class="btn btn-line re-aic-link" href="<?php echo esc_url( $page_url ); ?>">See AI Calls →</a>
      </div>
      <div class="re-aic-play">
        <div class="re-aic-clip" data-dur="<?php echo esc_attr( $c['dur'] ); ?>">
          <button type="button" class="re-aic-btn" aria-label="Play <?php echo esc_attr( $c['label'] ); ?> voice sample">
            <svg class="i-play" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5z"/></svg>
            <svg class="i-pause" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4.5" height="14" rx="1.2"/><rect x="13.5" y="5" width="4.5" height="14" rx="1.2"/></svg>
          </button>
          <span class="re-aic-lbl"><b>Hear a sample <?php echo esc_html( $c['label'] ); ?> call</b><span class="re-aic-st">Tap to play</span></span>
          <span class="re-aic-time"><?php echo esc_html( $c['dur'] ); ?></span>
          <audio preload="none" src="<?php echo esc_url( $audio_url ); ?>"></audio>
        </div>
        <blockquote class="re-aic-tr">
<?php foreach ( $c['lines'] as $l ) : ?>
          <p><b><?php echo esc_html( $l[0] ); ?>:</b> <?php echo esc_html( $l[1] ); ?></p>
<?php endforeach; ?>
        </blockquote>
      </div>
    </div>
  </div>
</section>
