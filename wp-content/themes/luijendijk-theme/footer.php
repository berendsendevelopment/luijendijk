<?php if (!defined('ABSPATH')) { exit; } ?>
<footer class="bg-brand-gray text-brand-cream py-16">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-12 mb-12">
      <div>
        <img src="<?php echo esc_url( get_template_directory_uri() . '/images/luijendijk-logo_1.png'); ?>" alt="" class="mb-4" style="max-width: 200px;">
        <!-- <h4 class="text-xl font-heading font-semibold text-white mb-4">Luijendijk Hoveniers</h4> -->
        <p class="text-sm text-gray-300 leading-relaxed">
          Ons bedrijf biedt nagenoeg elke denkbare dienst op het gebied van ‘groei en bloei’. Of het nou enkele vierkante meters privétuin of zelfs meerdere hectaren bedrijfsgroen betreft. Afgestemd op uw behoefte ontvangt u service op maat.
        </p>
      </div>
      <div>
        <h4 class="text-xl font-heading font-semibold text-white mb-4">Snelle links</h4>
        <?php
          wp_nav_menu([
            'theme_location' => 'footer',
            'container'      => false,
            'menu_class'     => 'space-y-2',
            'fallback_cb'    => false,
            'depth'          => 1, // alleen top-level links
            'link_before'    => '<span class="text-gray-300 hover:text-brand-orange">',
            'link_after'     => '</span>',
          ]);
        ?>
      </div>
      <div>
        <h4 class="text-xl font-heading font-semibold text-white mb-4">Contact</h4>
        <address class="not-italic text-sm text-gray-300 space-y-2 footer-contact">
          <p><a href="https://goo.gl/maps/o2E3HGnfDokZ6kFd9" target="_blank" class="inline-flex items-center hover:text-brand-orange transition-colors"><svg aria-hidden="true" class="w-4 h-4 mr-2 icon-current" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/></svg>Vordenseweg 21<br>7231 PC Warnsveld</a></p>
          <p><a href="tel:0575431693" class="inline-flex items-center hover:text-brand-orange transition-colors"><svg aria-hidden="true" class="w-4 h-4 mr-2 icon-current" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1 1 0 01.95-.27 11.72 11.72 0 003.71.59 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.72 11.72 0 00.59 3.71 1 1 0 01-.27.95l-2.2 2.13z"/></svg>0575 43 16 93</a></p>
          <p><a href="mailto:info@luijendijk-hoveniers.nl" class="inline-flex items-center hover:text-brand-orange transition-colors"><svg aria-hidden="true" class="w-4 h-4 mr-2 icon-current" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>info@luijendijk-hoveniers.nl</a></p>
        </address>
      </div>
      <div>
        <h4 class="text-xl font-heading font-semibold text-white mb-4">Volg ons</h4>
        <div class="flex space-x-4">
          <a href="https://www.facebook.com/hoveniersluijendijk/" target="_blank" aria-label="Facebook" class="text-gray-300 transition-colors fb-icon">
            <svg class="w-6 h-6 minimal-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
          </a>
          <a href="https://www.instagram.com/luijendijkhoveniers/" aria-label="Instagram" target="_blank" class="text-gray-300 transition-colors insta-icon">
            <svg class="w-6 h-6 minimal-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.069-4.85.069-3.204 0-3.584-.012-4.849-.069-3.224-.148-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4s1.791-4 4-4 4 1.79 4 4-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
          </a>
          <a href="https://www.linkedin.com/company/luijendijk-hoveniers/" aria-label="LinkedIn" target="_blank" class="text-gray-300 transition-colors linkd-icon">
            <svg class="w-6 h-6 minimal-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.982 0h-4.968v16h4.969v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.988v-10.131c0-7.88-8.922-7.593-11.018-3.714v-2.155z"/></svg>
          </a>
        </div>
        <div class="mt-6">
          <h4 class="text-xl font-heading font-semibold text-white mb-4">Partners:</h4>
          <div class="items-top partners w-3/4">
            <a href="https://nl.bio.top/" target="_blank" class="mb-2 inline-block"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/logos/BIOTOP_Logo-OfficialPartner_white.png'); ?>" alt=""></a>
            <a href="https://purepools.nl/" target="_blank"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/logos/logo_purepools.png'); ?>" alt=""></a>
          </div>
        </div>
      </div>
      <?php
        function luij_get_footer_reference_logos() {
          if (!function_exists('get_field')) return [];
          $logos = get_field('footer_reference_logos', 'option');
          return is_array($logos) ? $logos : [];
        }
      ?>
      <?php $logos = luij_get_footer_reference_logos(); ?>

      <?php if (!empty($logos)): ?>
        <div class="hidden md:block">
          <h4 class="text-xl font-heading font-semibold text-white mb-4">Referenties</h4>

          <div class="swiper mySwiper">
            <div class="swiper-wrapper items-center">

              <?php foreach ($logos as $logo): ?>
                <div class="swiper-slide flex justify-center">
                  <img
                    src="<?php echo esc_url($logo['url']); ?>"
                    alt="<?php echo esc_attr($logo['alt'] ?: 'Referentie logo'); ?>"
                    class="h-16 object-contain"
                    loading="lazy"
                  >
                </div>
              <?php endforeach; ?>

            </div>
          </div>
        </div>
      <?php endif; ?>
      <!-- <div class="hidden md:block">
        <h4 class="text-xl font-heading font-semibold text-white mb-4">Referenties</h4>
        <div class="swiper mySwiper bg-transparent">
          <div class="swiper-wrapper items-center">
            <div class="swiper-slide flex justify-center"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/logos/NLGreenlabel.png'); ?>" alt="Logo 1" class="h-12 object-contain"></div>
            <div class="swiper-slide flex justify-center"><img src="https://www.hoogwerken.nl/wp-content/uploads/2019/03/vca-logo-transparant-footer-500x226.png" alt="Logo 2" class="h-12 object-contain"></div>
            <div class="swiper-slide flex justify-center"><img src="https://www.hoveniersbedrijfdeweerdt.nl/wp-content/uploads/logo_vhg.png" alt="Logo 3" class="h-12 object-contain"></div>
          </div>
        </div>
      </div> -->
    </div>
    <div class="mt-12 border-t border-gray-700 pt-8 text-center">
      <p class="text-sm text-gray-400">&copy; <span id="currentYear"></span> Luijendijk Hoveniers. Alle rechten voorbehouden. Design en realisatie <a href="https://www.berendsen.dev">Berendsen Development</a></p>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
