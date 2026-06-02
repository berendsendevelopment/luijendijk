<?php

/**
 * Template Name: Pagina met Secties (ACF)
 */
if (!defined('ABSPATH')) exit;
get_header();

while (have_posts()) : the_post();
?>
<?php
function luij_get_header_slider_images() {

  // 1. Pagina-specifieke slider
  if (function_exists('get_field')) {
    $page_slider = get_field('header_slider');
    if (is_array($page_slider) && count($page_slider)) {
      return $page_slider;
    }
  }

  // 2. Default slider (theme options)
  if (function_exists('get_field')) {
    $default_slider = get_field('default_header_slider', 'option');
    if (is_array($default_slider) && count($default_slider)) {
      return $default_slider;
    }
  }

  // 3. Hard fallback (theme images)
  return [
    ['url' => get_template_directory_uri() . '/images/nieuw/GVBF-PDB-WPB-030.jpg'],
    ['url' => get_template_directory_uri() . '/images/nieuw/tor web-10.jpg'],
    ['url' => get_template_directory_uri() . '/images/nieuw/wil web-11.jpg'],
    ['url' => get_template_directory_uri() . '/images/nieuw/tor web-11.jpg'],
  ];
}

?>
  <!-- Hero Section -->
  <header class="min-h-80 flex items-center justify-center pt-24 pb-16 bg-brand-cream relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
      <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <pattern id="subtleGrid" width="80" height="80" patternUnits="userSpaceOnUse">
            <path d="M 80 0 L 0 0 0 80" fill="none" stroke="#E5E7EB" stroke-width="0.5" />
          </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#subtleGrid)" />
      </svg>
    </div>
     <?php $slides = luij_get_header_slider_images(); ?>

  <div id="heroSlider" class="absolute inset-0 z-0">
    <?php foreach ($slides as $index => $img): ?>
      <div
        class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 heroSlide <?php echo $index === 0 ? 'opacity-100' : 'opacity-0'; ?>"
        style="background-image: url('<?php echo esc_url($img['url']); ?>')">
      </div>
    <?php endforeach; ?>
  </div>
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 observe-me fade-in delay-500">
      <svg class="w-6 h-6 text-brand-orange animate-bounce" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
        <path d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
      </svg>
    </div>
    <div class="mb-8 absolute bottom-8 z-2">
      <h1 class="text-4xl lg:text-5xl font-heading font-semibold text-white mb-4"><?php the_title(); ?></h1>
    </div>

    <!-- partner logo's -->
     <?php $partner_logos = luij_get_header_partner_logos(); ?>

<?php if (!empty($partner_logos)): ?>
  <div class="absolute bottom-6 left-0 right-0 z-20">
    <div class="container mx-auto px-6 lg:px-8">
      <div class="hero-partner-logos flex flex-wrap items-center justify-center lg:justify-end gap-4 w-full">

        <?php foreach ($partner_logos as $item): 
          $img  = $item['logo'] ?? null;
          $link = $item['link'] ?? '';
          if (!$img) continue;
        ?>

          <?php if ($link): ?>
            <a href="<?php echo esc_url($link); ?>" target="_blank" rel="noopener noreferrer">
          <?php endif; ?>

            <img
              src="<?php echo esc_url($img['url']); ?>"
              alt="<?php echo esc_attr($img['alt'] ?: 'Partner logo'); ?>"
              class="hero-partner-logo h-10 md:h-12 object-contain opacity-90 hover:opacity-100 transition"
              loading="lazy"
            >

          <?php if ($link): ?>
            </a>
          <?php endif; ?>

        <?php endforeach; ?>

      </div>
    </div>
  </div>
<?php endif; ?>
  </header>
  <main>
    <?php
    // while (have_posts()) : the_post();

    // Loop over Flexible Content
    if (have_rows('secties')) :
      while (have_rows('secties')) : the_row();

        // ---------- INTRO ----------
        if (get_row_layout() === 'intro') :
          $kop = get_sub_field('kop');
          $txt = get_sub_field('tekst');
    ?>
          <section class="py-14 md:py-20 bg-white">
            <div class="container mx-auto px-6 lg:px-8">
              <div class="text-left mb-8">
                <?php if ($kop): ?>
                  <h2 class="text-3xl md:text-4xl font-heading font-semibold text-brand-green mb-3"><?php echo esc_html($kop); ?></h2>
                <?php endif; ?>
                <div class="mt-2 h-1 w-20 bg-brand-orange rounded-full"></div>
              </div>
              <div class="prose w-full prose-p:text-brand-gray-medium">
                <?php echo apply_filters('the_content', $txt); ?>
              </div>
            </div>
          </section>

        <?php
        // ---------- IMAGE + TEXT ----------
        elseif (get_row_layout() === 'img_text') :
          $kop   = get_sub_field('kop');
          $tekst = get_sub_field('tekst');
          $img   = get_sub_field('afbeelding');
          $pos   = get_sub_field('img_pos') ?: 'right';
          $ctaL  = get_sub_field('cta_label');
          $ctaU  = get_sub_field('cta_url');
          $left  = $pos === 'left';
        ?>
          <section class="py-16 lg:py-24 bg-brand-cream">
            <div class="container mx-auto px-6 lg:px-8">
              <div class="grid md:grid-cols-2 gap-10 items-center">
                <div class="<?php echo $left ? 'order-2 md:order-1' : 'order-2'; ?>">
                  <?php if ($kop): ?><h3 class="text-3xl font-heading font-semibold text-brand-green mb-4"><?php echo esc_html($kop); ?></h3><?php endif; ?>
                  <div class="prose prose-p:text-brand-gray-medium max-w-none mb-6"><?php echo apply_filters('the_content', $tekst); ?></div>
                </div>
                <div class="<?php echo $left ? 'order-1 md:order-2' : 'order-1'; ?>">
                  <?php if ($img): ?>
                    <img src="<?php echo esc_url($img['url']); ?>" alt="<?php echo esc_attr($img['alt']); ?>" class="rounded-xl shadow-xl w-full h-full object-cover">
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </section>

        <?php
        // ---------- FEATURES ----------
        elseif (get_row_layout() === 'features') :
          $kop = get_sub_field('kop');
          $items = get_sub_field('items') ?: [];
        ?>
          <section class="py-16 lg:py-24 bg-white">
            <div class="container mx-auto px-6 lg:px-8">
              <?php if ($kop): ?>
                <div class="text-center mb-10">
                  <h2 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-3"><?php echo esc_html($kop); ?></h2>
                  <div class="mt-4 h-1 w-24 bg-brand-orange mx-auto rounded-full"></div>
                </div>
              <?php endif; ?>
              <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($items as $it): ?>
                  <div class="bg-brand-cream rounded-xl p-6 shadow-md">
                    <?php if (!empty($it['icoon'])): ?>
                      <div class="text-2xl mb-3"><?php echo esc_html($it['icoon']); ?></div>
                    <?php endif; ?>
                    <h3 class="text-xl font-heading text-brand-green mb-2"><?php echo esc_html($it['titel']); ?></h3>
                    <p class="text-brand-gray-medium"><?php echo esc_html($it['tekst']); ?></p>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </section>

        <?php
        // ---------- FAQ ----------
        elseif (get_row_layout() === 'faq') :
          $kop = get_sub_field('kop');
          $vragen = get_sub_field('vragen') ?: [];
        ?>
          <section class="py-16 lg:py-24 bg-brand-cream">
            <div class="container mx-auto px-6 lg:px-8">
              <?php if ($kop): ?>
                <div class="text-center mb-10">
                  <h2 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-3"><?php echo esc_html($kop); ?></h2>
                  <div class="mt-4 h-1 w-24 bg-brand-orange mx-auto rounded-full"></div>
                </div>
              <?php endif; ?>
              <div class="max-w-3xl mx-auto">
                <?php foreach ($vragen as $i => $row): ?>
                  <details class="faq-item bg-white rounded-xl shadow-sm p-5 mb-4" <?php echo $i === 0 ? 'open' : ''; ?>>
                    <summary class="cursor-pointer font-700 text-l text-brand-green flex items-center justify-between">
                      <span class="font-semibold text-large"><?php echo esc_html($row['vraag']); ?></span>
                      <span class="ml-3 text-brand-orange">+</span>
                    </summary>
                    <div class="mt-3 prose prose-p:text-brand-gray-medium">
                      <?php echo wp_kses_post($row['antwoord']); ?>
                    </div>
                  </details>
                <?php endforeach; ?>
              </div>
            </div>
          </section>

          <?php
        // ---------- GALERIJ ----------
        elseif (get_row_layout() === 'gallery') :
          $kop      = get_sub_field('kop');
          $imgs     = get_sub_field('afbeeldingen') ?: [];
          $klikbaar = (bool) (get_sub_field('klikbaar') ?? false);

          // Sla over als er geen afbeeldingen zijn
          if (!empty($imgs)) :

            // Unieke ID voor deze sectie (belangrijk als je meerdere galerijen hebt)
            static $gal_i = 0;
            $gal_i++;
            $wrap_id   = 'acfGallery-' . $gal_i;
            $main_sel  = '#' . $wrap_id . ' .acfGallerySwiper';
            $thumb_sel = '#' . $wrap_id . ' .acfGalleryThumbs';
          ?>
            <section class="py-16 lg:py-24 bg-white" id="<?php echo esc_attr($wrap_id); ?>">
              <div class="container mx-auto px-6 lg:px-8">
                <?php if ($kop): ?>
                  <h2 class="text-3xl font-heading text-brand-green mb-6 text-center"><?php echo esc_html($kop); ?></h2>
                <?php endif; ?>

                <!-- Grote slider -->
                <div class="swiper acfGallerySwiper rounded-xl overflow-hidden shadow-lg mb-4">
                  <div class="swiper-wrapper">
                    <?php foreach ($imgs as $g):
                      $full  = $g['sizes']['large'] ?? $g['url'];
                      $alt   = $g['alt'] ?? '';
                    ?>
                      <div class="swiper-slide">
                        <?php if ($klikbaar): ?>
                          <a href="<?php echo esc_url($g['url']); ?>" target="_blank" rel="noopener">
                            <img src="<?php echo esc_url($full); ?>" alt="<?php echo esc_attr($alt); ?>" class="w-full h-[420px] md:h-[520px] object-cover" />
                          </a>
                        <?php else: ?>
                          <img src="<?php echo esc_url($full); ?>" alt="<?php echo esc_attr($alt); ?>" class="w-full h-[420px] md:h-[520px] object-cover" />
                        <?php endif; ?>
                      </div>
                    <?php endforeach; ?>
                  </div>

                  <!-- Navigatie -->
                  <div class="swiper-button-prev" aria-label="Vorige"></div>
                  <div class="swiper-button-next" aria-label="Volgende"></div>
                </div>

                <!-- Thumbnails -->
                <?php if (count($imgs) > 1): ?>
                  <div class="swiper acfGalleryThumbs">
                    <div class="swiper-wrapper">
                      <?php foreach ($imgs as $g):
                        $thumb = $g['sizes']['medium'] ?? $g['url'];
                        $alt   = $g['alt'] ?? '';
                      ?>
                        <div class="swiper-slide">
                          <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($alt); ?>" class="w-full h-24 object-cover rounded-md" />
                        </div>
                      <?php endforeach; ?>
                    </div>
                  </div>
                <?php endif; ?>
              </div>

              <?php
              // Inline init per galerie (unieke selectors)
              add_action('wp_footer', function () use ($main_sel, $thumb_sel) { ?>
                <script>
                  (function() {
                    // Thumbs (optioneel)
                    var thumbsEl = document.querySelector('<?php echo $thumb_sel; ?> .swiper-wrapper');
                    var thumbs;
                    if (thumbsEl && thumbsEl.children.length > 0) {
                      thumbs = new Swiper('<?php echo $thumb_sel; ?>', {
                        slidesPerView: 6,
                        spaceBetween: 12,
                        watchSlidesProgress: true,
                        breakpoints: {
                          0: {
                            slidesPerView: 4
                          },
                          640: {
                            slidesPerView: 6
                          },
                          1024: {
                            slidesPerView: 8
                          }
                        }
                      });
                    }

                    // Main
                    new Swiper('<?php echo $main_sel; ?>', {
                      loop: false,
                      spaceBetween: 12,
                      navigation: {
                        nextEl: '<?php echo $main_sel; ?> .swiper-button-next',
                        prevEl: '<?php echo $main_sel; ?> .swiper-button-prev'
                      },
                      thumbs: thumbs ? {
                        swiper: thumbs
                      } : undefined
                    });
                  })();
                </script>
              <?php }, 100);
              ?>
            </section>
          <?php
          endif; // imgs

        // ---------- CTA ----------
        elseif (get_row_layout() === 'cta') :
          $kop  = get_sub_field('kop');
          $sub  = get_sub_field('sub');
          $lab  = get_sub_field('label');
          $url  = get_sub_field('url');

          // Nieuwe velden
          $bg       = get_sub_field('bg');               // array | null
          $overlay  = (bool) (get_sub_field('overlay_on') ?? true);
          $ov_color = get_sub_field('overlay_color') ?: 'black';
          $ov_str   = (string) (get_sub_field('overlay_strength') ?: '40');
          $textmode = get_sub_field('text_mode') ?: 'light';
          $fixed    = (bool) (get_sub_field('fixed') ?? false);

          // Achtergrondstijl
          $bg_style = $bg ? 'style="background-image:url(' . esc_url($bg['url']) . ')"' : '';
          $bg_classes = 'relative overflow-hidden ' . ($bg ? 'bg-cover bg-center ' : 'bg-brand-cream ');
          if ($fixed && $bg) $bg_classes .= 'bg-fixed ';

          // Tekstkleur modus
          $text_classes = ($textmode === 'light')
            ? 'text-white'
            : 'text-brand-green';

          // Subtekst kleur afhankelijk van modus
          $sub_classes = ($textmode === 'light')
            ? 'text-white/90'
            : 'text-brand-gray-medium';
          ?>
          <section class="py-16 lg:py-20 <?php echo $bg_classes; ?>" <?php echo $bg_style; ?>>
            <div class="absolute inset-0" style="background-color: #000000a8;"></div>
            <div class="relative container mx-auto px-6 lg:px-8 text-center">
              <?php if ($kop): ?>
                <h2 class="text-3xl md:text-4xl font-heading mb-3 font-semibold <?php echo $text_classes; ?>">
                  <?php echo esc_html($kop); ?>
                </h2>
              <?php endif; ?>
              <?php if ($sub): ?>
                <p class="text-lg max-w-2xl mx-auto mb-6 <?php echo $sub_classes; ?>">
                  <?php echo esc_html($sub); ?>
                </p>
              <?php endif; ?>
              <?php if ($lab && $url): ?>
                <a href="<?php echo esc_url($url); ?>"
                  class="inline-block bg-brand-orange hover:bg-orange-600 text-white font-medium py-3 px-8 rounded-full shadow-md transition">
                  <?php echo esc_html($lab); ?>
                </a>
              <?php endif; ?>
            </div>
          </section>
        <?php

        elseif (get_row_layout() === 'contact_cf7') :
          $kop   = get_sub_field('kop');
          $sub   = get_sub_field('sub');
          $cf7   = trim((string) get_sub_field('cf7'));

          $showI = (bool) get_sub_field('show_info');
          $adres = get_sub_field('adres');
          $tel   = trim((string) get_sub_field('tel'));
          $email = trim((string) get_sub_field('email'));
          $open  = get_sub_field('open');

          $showM = (bool) get_sub_field('show_map');
          $mapH  = (string) (get_sub_field('map_h') ?: '64');

          // Kaart-hoogte naar Tailwind utility class
          $map_h_class = 'h-' . preg_replace('/[^0-9]/', '', $mapH);
        ?>
          <section class="py-16 lg:py-24 bg-white" id="contact">
            <div class="container mx-auto px-6 lg:px-8">

              <!-- Titel / intro -->
              <?php if ($kop || $sub): ?>
                <div class="text-center mb-12 lg:mb-16">
                  <?php if ($kop): ?>
                    <h2 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-3">
                      <?php echo esc_html($kop); ?>
                    </h2>
                  <?php endif; ?>
                  <?php if ($sub): ?>
                    <p class="text-lg text-brand-gray-medium max-w-2xl mx-auto">
                      <?php echo esc_html($sub); ?>
                    </p>
                  <?php endif; ?>
                  <div class="mt-4 h-1 w-24 bg-brand-orange mx-auto rounded-full"></div>
                </div>
              <?php endif; ?>

              <!-- Grid: formulier + info -->
              <div class="grid lg:grid-cols-3 gap-8 items-start">
                <div class="lg:col-span-2">
                  <div class="max-w-3xl bg-brand-cream p-8 md:p-12 rounded-xl shadow-xl mx-auto">
                    <?php
                    // CF7 shortcode renderen (veilig)
                    if ($cf7 && has_shortcode($cf7, 'contact-form-7')) {
                      echo do_shortcode($cf7);
                    } elseif ($cf7) {
                      // fallback: probeer gewoon te renderen
                      echo do_shortcode($cf7);
                    } else {
                      echo '<div class="text-brand-gray-medium">Voeg de Contact Form 7 shortcode toe in de sectie-instellingen.</div>';
                    }
                    ?>
                  </div>
                </div>

                <?php if ($showI): ?>
                  <aside class="space-y-6">
                    <!-- Kaart (optioneel) -->
                    <?php if ($showM): ?>
                      <div class="rounded-xl overflow-hidden shadow">
                        <div class="<?php echo esc_attr($map_h_class); ?>">
                          <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d2449.4145857807507!2d6.2708072!3d52.1267796!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c7934f2c8f32d1%3A0x49275165bf8a60cc!2sLuijendijk%20Hoveniers!5e0!3m2!1snl!2snl!4v1761126083793!5m2!1snl!2snl" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                      </div>
                    <?php endif; ?>
                    <?php if ($adres): ?>
                      <div class="bg-brand-cream rounded-xl p-6 shadow">
                        <h3 class="text-xl font-heading text-brand-green mb-3">Adres</h3>
                        <div class="prose max-w-none prose-p:text-brand-gray-medium">
                          <?php echo apply_filters('the_content', $adres); ?>
                        </div>
                      </div>
                    <?php endif; ?>

                    <?php if ($tel || $email): ?>
                      <div class="bg-brand-cream rounded-xl p-6 shadow">
                        <h3 class="text-xl font-heading text-brand-green mb-3">Contact</h3>
                        <ul class="space-y-1 text-brand-gray-medium">
                          <?php if ($tel): ?>
                            <li>Tel: <a class="underline hover:no-underline" href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $tel)); ?>"><?php echo esc_html($tel); ?></a></li>
                          <?php endif; ?>
                          <?php if ($email): ?>
                            <li>E-mail: <a class="underline hover:no-underline" href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></li>
                          <?php endif; ?>
                        </ul>
                      </div>
                    <?php endif; ?>

                    <?php if ($open): ?>
                      <div class="bg-brand-cream rounded-xl p-6 shadow">
                        <h3 class="text-xl font-heading text-brand-green mb-3">Openingstijden</h3>
                        <div class="prose max-w-none prose-p:text-brand-gray-medium">
                          <?php echo apply_filters('the_content', $open); ?>
                        </div>
                      </div>
                    <?php endif; ?>
                  </aside>
                <?php endif; ?>
              </div>
            </div>
          </section>
      <?php
        endif;

      endwhile;
    else:
      // Geen secties? Toon gewone content
      ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class('container mx-auto px-6 lg:px-8 py-16 lg:py-24'); ?>>
        <header class="mb-8">
          <h1 class="text-4xl lg:text-5xl font-heading font-semibold text-brand-green mb-4"><?php the_title(); ?></h1>
        </header>
        <div class="prose max-w-none text-brand-gray-dark">
          <?php the_content(); ?>
        </div>
      </article>
  <?php
    endif;

  endwhile;
  ?>
  </main>

  <?php get_footer(); ?>