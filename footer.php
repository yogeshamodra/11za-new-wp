<?php

/**
 * Site footer, floating WhatsApp button and wp_footer().
 */
?>
<?php if (! za_signup_bare()) : ?>
  <footer>
    <div class="container wrap">
      <div class="fcols" id="fcols">
        <div>
          <span data-logo="" style="display: block; width: 150px"><img class="logo-img full" src="<?php echo za_asset('images/11ZA_logo.png'); ?>" alt="11za" width="1508" height="692"></span>
          <p>Official WhatsApp Business API platform for growing Indian businesses.</p>
          <div class="fbadges">
            <div>
              <div>
                Recognised by
              </div>
              <div>
                <img src="<?php echo za_asset('images/startupindia.png'); ?>" alt="Recognised by Startup India" width="142" height="32" loading="lazy">
              </div>
            </div>
          </div>
        </div>
        <?php
        wp_nav_menu(
          array(
            'theme_location' => 'footer',
            'container'      => false,
            'items_wrap'     => '%3$s',
            'walker'         => new ZA_Footer_Walker(),
            'fallback_cb'    => false,
            'depth'          => 2,
          )
        );
        ?>
      </div>
      <div class="fbar">
        <div class="fsocial" aria-label="11za on social media"><a href="https://www.linkedin.com/company/11za" target="_blank" rel="noopener" aria-label="11za on LinkedIn" title="LinkedIn"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.5h4V21H3zM9.5 9.5h3.8v1.6h.1c.5-1 1.8-1.9 3.7-1.9 4 0 4.7 2.6 4.7 6V21h-4v-5.2c0-1.3 0-2.9-1.8-2.9s-2 1.4-2 2.8V21h-4z" />
            </svg></a><a href="https://twitter.com/11zaofficial" target="_blank" rel="noopener" aria-label="11za on X" title="X"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.3-8.3L2 3h6.4l4.4 5.8zm-1.1 16.2h1.7L7.4 4.7H5.6z" />
            </svg></a><a href="https://www.instagram.com/11zaofficial/" target="_blank" rel="noopener" aria-label="11za on Instagram" title="Instagram"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <rect x="3.2" y="3.2" width="17.6" height="17.6" rx="5" fill="none" stroke="currentColor" stroke-width="2" />
              <circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2" />
              <circle cx="17.2" cy="6.8" r="1.2" />
            </svg></a><a href="https://www.facebook.com/11zaofficial/" target="_blank" rel="noopener" aria-label="11za on Facebook" title="Facebook"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M13.5 22v-8.2h2.8l.4-3.3h-3.2V8.4c0-.9.3-1.6 1.7-1.6h1.7V3.9c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.4H7.4v3.3h2.8V22z" />
            </svg></a></div>
        <div class="fapps">
          <a class="fplay" href="https://play.google.com/store/apps/details?id=com.engees11za" target="_blank" rel="noopener" aria-label="Get the 11za app on Google Play"><svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true">
              <path fill="#00D26A" d="M3.600 2.300 13.300 12 3.600 21.700a1.500 1.500 0 0 1-.4-1V3.300c0-.4.100-.7.400-1z" />
              <path fill="#FFC107" d="m16.600 8.700-3.300 3.300 3.300 3.300 3.800-2.200c1-.6 1-1.600 0-2.200z" />
              <path fill="#FF3D57" d="m13.300 12-9.700 9.700c.4.300 1 .3 1.600 0l11.400-6.400z" />
              <path fill="#2196F3" d="M5.200 2.300c-.6-.3-1.200-.3-1.600 0L13.300 12l3.300-3.300z" />
            </svg><span><small>Get it on</small>Google Play</span></a>
          <a class="fplay" href="https://apps.apple.com/in/app/11za/id6443972158" target="_blank" rel="noopener" aria-label="Download the 11za app on the App Store"><svg width="20" height="20" viewBox="0 0 24 24" fill="#fff" aria-hidden="true">
              <path d="M16.400 12.600c0-2.300 1.900-3.400 2-3.500-1.100-1.600-2.800-1.800-3.400-1.800-1.400-.1-2.800.9-3.500.9s-1.800-.8-3-.8c-1.500 0-3 .9-3.800 2.300-1.600 2.800-.4 7 1.200 9.300.8 1.100 1.700 2.400 2.900 2.300 1.200 0 1.600-.8 3-.8s1.800.8 3 .7c1.300 0 2.100-1.100 2.800-2.200.9-1.300 1.200-2.500 1.300-2.600-.1 0-2.500-1-2.500-3.800zM14.200 5.700c.6-.8 1.100-1.800.9-2.900-.9 0-2 .6-2.700 1.400-.6.700-1.100 1.800-1 2.800 1 .1 2-.5 2.800-1.300z" />
            </svg><span><small>Download on the</small>App Store</span></a>
        </div>
      </div>
      <?php if (! is_front_page()) : ?>
        <!-- <div class="cities" id="cities"><b style="color:var(--navy)">WhatsApp API in:</b> <?php
                                                                                                wp_nav_menu(
                                                                                                  array(
                                                                                                    'theme_location' => 'footer_cities',
                                                                                                    'container'      => false,
                                                                                                    'items_wrap'     => '%3$s',
                                                                                                    'walker'         => new ZA_Links_Walker(),
                                                                                                    'fallback_cb'    => false,
                                                                                                    'depth'          => 1,
                                                                                                  )
                                                                                                );
                                                                                                ?></div> -->
      <?php endif; ?>
      <div class="legal">
        <span>© 2022 – <?php echo esc_html(date('Y')); ?> Engees Communications Private Limited · Made in
          Surat, India</span><span><?php
                                    echo preg_replace(
                                      '~</a><a~',
                                      '</a> · <a',
                                      wp_nav_menu(
                                        array(
                                          'theme_location' => 'footer_legal',
                                          'container'      => false,
                                          'items_wrap'     => '%3$s',
                                          'walker'         => new ZA_Links_Walker(),
                                          'fallback_cb'    => false,
                                          'depth'          => 1,
                                          'echo'           => false,
                                        )
                                      )
                                    );
                                    ?></span>
      </div>
    </div>
  </footer>

  <script src="<?php echo za_asset('js/wa-popup.js'); ?>?v=<?php echo filemtime(get_template_directory() . '/assets/js/wa-popup.js'); ?>"></script>
  <a class="wa-float" href="https://wa.me/919726654060" aria-label="Chat with 11za on WhatsApp"><img src="<?php echo za_asset('images/whatsapp.png'); ?>" alt="WhatsApp" width="40" height="40" style="width:100%;height:100%;border-radius:50%;display:block"></a>
<?php endif; ?>

<script>
  /* Mobile menu open: block background touch-scroll (iOS ignores overflow:hidden on html) */
  (function() {
    var m = document.querySelector('header.top .menu');
    if (!m) return;
    document.addEventListener('touchmove', function(e) {
      if (m.open && !e.target.closest('.mpanel')) e.preventDefault();
    }, {
      passive: false
    });
  })();
</script>
<?php wp_footer(); ?>
</body>

</html>