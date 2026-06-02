<?php
/* Template Name: Home Page Template */
if (!defined('ABSPATH')) { exit; }
get_header();
?>

<!-- Hero Section -->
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
<header class="min-h-screen flex items-center justify-center pt-24 pb-16 bg-brand-cream relative overflow-hidden" id="heroHome">
  <div class="absolute inset-0 opacity-10">
    <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="subtleGrid" width="80" height="80" patternUnits="userSpaceOnUse"><path d="M 80 0 L 0 0 0 80" fill="none" stroke="#E5E7EB" stroke-width="0.5" /></pattern></defs>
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

  <!-- <div id="heroSlider" class="absolute inset-0 z-0">
    <div class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-100 heroSlide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/nieuw/GVBF-PDB-WPB-030.jpg'); ?>')"></div>
    <div class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0 heroSlide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/nieuw/tor web-10.jpg'); ?>')"></div>
    <div class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0 heroSlide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/nieuw/wil web-11.jpg'); ?>')"></div>
    <div class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0 heroSlide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/nieuw/tor web-11.jpg'); ?>')"></div>
  </div> -->
  <div class="container mx-auto px-6 lg:px-8 text-center relative z-10">
    <div class="observe-me slide-up">
      <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-heading font-bold hero-text mb-6">
        <?php if(is_page(63) == true){ ?> Uw droomzwembad<?php }else { ?> Uw droomtuin<?php } ?>, <br><span class="">vakkundig gerealiseerd</span>.
      </h1>
    </div>
    <div class="observe-me slide-up delay-100">
<!--       <p class="text-lg md:text-xl text-brand-gray max-w-3xl mx-auto mb-10">
        Luijendijk Hoveniers transformeert uw buitenruimte tot een oase van rust en schoonheid. Van minimalistisch ontwerp tot weelderige natuurzwembaden, wij brengen uw visie tot leven.
      </p> -->
    </div>
    <div class="observe-me slide-up delay-200">
      <a href="#services" class="bg-brand-green text-white font-medium py-4 px-10 rounded-full text-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 inline-block">
        Ontdek onze expertise
      </a>
    </div>
  </div>
  <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 observe-me fade-in delay-500">
    <svg class="w-6 h-6 text-brand-orange animate-bounce" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
      <path d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
    </svg>
  </div>
</header>

<!-- intro tekst -->
<?php
$intro_link = get_field('intro_link');
?>
<section id="intro" class="py-16 lg:py-24 bg-brand-cream">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
      <div class="lg:w-full text-center lg:text-left slide-right">
        <h2 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-4"><?php the_field("intro_titel"); ?></h2>
        <div class="mb-6 h-1 w-20 bg-brand-orange rounded-full lg:mx-0 mx-auto"></div>
        <div class="text-lg text-brand-gray-medium mb-12 leading-relaxed">
          <?php the_field("intro_tekst"); ?>
        </div>
        <?php if ($intro_link): ?>
          <a href="<?php echo esc_url($intro_link['url']); ?>" class="bg-brand-orange hover:bg-orange-600 text-white font-medium py-3 px-8 rounded-full mt-8 shadow-md hover:shadow-lg transition-all duration-300 transform hover:scale-105"><?php echo esc_html($intro_link['title']); ?></a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- Services Section -->
<section id="services" class="py-16 lg:py-24 bg-white">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="text-center mb-12 lg:mb-16 slide-up">
      <h2 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-3"><?php the_field("diensten_titel"); ?></h2>
      <p class="text-lg text-brand-gray-medium max-w-2xl mx-auto"><?php the_field("diensten_subtitel"); ?></p>
      <div class="mt-4 h-1 w-24 bg-brand-orange mx-auto rounded-full"></div>
    </div>

    <div class="lg:grid lg:grid-cols-2 lg:gap-12">
      <!-- Service Cards replicated as in the static version; update image paths as needed -->
      <?php
      $services = [];
      $rows = get_field('diensten');
        if( $rows ) {
            foreach( $rows as $row ) {
                // var_dump($row);
                $services[] = [
                  'title' => $row['dienst_titel'],
                  'desc' => $row['dienst_tekst'],
                  'img' => is_array($row['dienst_afbeelding']) ? $row['dienst_afbeelding']['url'] : '',
                  'url' => is_array($row['dienst_url']) ? $row['dienst_url']['url'] : ''
                ];
            }
        }
      $delay = 100;
      foreach ($services as $s):
      ?>
		 
      <div class="bg-brand-cream w-full mb-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 observe-me slide-up" style="--delay: <?php echo $delay; ?>ms;">
		
        <div class="grid md:grid-cols-2 items-stretch h-full">
          <div class="left pr-8 p-8 flex flex-col justify-center">
			  <a href="<?php echo esc_url($s['url']); ?>"><h3 class="text-3xl font-heading font-semibold text-brand-green mb-3"><?php echo esc_html($s['title']); ?></h3></a>
            <p class="text-brand-gray-medium leading-relaxed mb-4"><?php echo esc_html($s['desc']); ?></p>
            <a href="<?php echo esc_url($s['url']); ?>" class="font-medium text-brand-orange hover:text-orange-700 transition-colors group">Lees Meer <span class="transform transition-transform duration-200 inline-block group-hover:translate-x-1">&rarr;</span></a>
          </div>
          <div class="right md:pl-8 img_cutoff h-full">
			  <a href="<?php echo esc_url($s['url']); ?>">
            <img src="<?php echo esc_url( $s['img']); ?>" alt="" class="w-full h-full rounded-lg shadow-md object-cover">
			  </a>
          </div>
        </div>
		  
      </div>
		
      <?php $delay += 100; endforeach; ?>
    </div>
  </div>
</section>

<!-- Featured Projects Section -->
<?php
// Laatste 2 projecten
$q = new WP_Query([
  'post_type'      => 'project',
  'post_status'    => 'publish',
  'posts_per_page' => 2,
  'orderby'        => 'date',
  'order'          => 'DESC',
]);
?>

<section id="projects" class="py-16 lg:py-24 bg-brand-cream">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="text-center mb-12 lg:mb-16 slide-up">
      <h2 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-3"><?php the_field("projecten_titel"); ?></h2>
      <p class="text-lg text-brand-gray-medium max-w-2xl mx-auto"><?php the_field("projecten_subtitel"); ?></p>
      <div class="mt-4 h-1 w-24 bg-brand-orange mx-auto rounded-full"></div>
    </div>
    <?php if ($q->have_posts()): ?>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
        <?php while ($q->have_posts()): $q->the_post(); ?>
          <?php
            // Afbeelding
            $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
            if (!$thumb) {
              $thumb = get_template_directory_uri() . '/images/placeholder-project.jpg'; // optionele fallback
            }

            // Plaats/ondertitel (ACF 'plaats' of 1e project_cat term)
            $plaats = function_exists('get_field') ? trim((string) get_field('plaats')) : '';
            if ($plaats === '') {
              $terms = get_the_terms(get_the_ID(), 'project_cat');
              if ($terms && !is_wp_error($terms)) $plaats = esc_html($terms[0]->name);
            }
          ?>
          <article class="group rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-shadow duration-300 bg-brand-cream">
            <a href="<?php the_permalink(); ?>" class="block">
              <div class="w-full h-64 md:h-80 bg-brand-gray-light">
                <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover">
              </div>
            </a>
            <div class="p-6 bg-white">
              <h3 class="text-xl font-heading font-semibold text-brand-green mb-2">
                <a class="hover:underline" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h3>
              <?php if ($plaats): ?>
                <p class="text-brand-gray-medium text-sm mb-4"><?php echo esc_html($plaats); ?></p>
              <?php endif; ?>
              <a href="<?php the_permalink(); ?>" class="font-medium text-brand-orange hover:text-orange-700 transition-colors">
                Bekijk project →
              </a>
            </div>
          </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    <div class="text-center mt-12 observe-me fade-in">
      <a href="<?php echo esc_url( get_post_type_archive_link('project') ); ?>" class="bg-brand-green hover:bg-green-700 text-white font-medium py-3 px-8 rounded-full shadow-md hover:shadow-lg transition-all duration-300 transform hover:scale-105">Alle Projecten</a>
    </div>
    <?php else: ?>
      <p class="text-brand-gray-medium">Nog geen projecten gepubliceerd.</p>
    <?php endif; ?>
  </div>
</section>

<!-- About Section -->
<?php
$fototekst_afbeelding = get_field('fototekst_afbeelding');
$fototekst_link = get_field('fototekst_url');
?>
<section id="about" class="py-16 lg:py-24 bg-white">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
      <div class="lg:w-1/2  slide-left">
        <div class="w-full aspect-square max-w-md mx-auto lg:max-w-none bg-brand-gray-light rounded-xl shadow-xl flex items-center justify-center text-brand-gray-medium">
          <img src="<?php echo esc_url( $fototekst_afbeelding['url']); ?>" alt="" class="w-full h-full object-cover rounded-xl">
        </div>
      </div>
      <div class="lg:w-1/2 text-center lg:text-left slide-right">
        <h2 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-4"><?php the_field("fototekst_titel"); ?></h2>
        <div class="mb-6 h-1 w-20 bg-brand-orange rounded-full lg:mx-0 mx-auto"></div>
        <p class="text-lg text-brand-gray-medium mb-12 leading-relaxed">
          <?php the_field("fototekst_tekst"); ?>
        </p>
        <?php if ($fototekst_link): ?>
          <a href="<?php echo esc_url($fototekst_link['url']); ?>" class="bg-brand-orange hover:bg-orange-600 text-white font-medium py-3 px-8 rounded-full mt-8 shadow-md hover:shadow-lg transition-all duration-300 transform hover:scale-105"><?php echo esc_html($fototekst_link['title']); ?></a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="py-16 lg:py-24 bg-brand-cream">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="text-center mb-12 lg:mb-16 slide-up">
      <h2 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-3"><?php the_field("reviews_titel"); ?></h2>
      <p class="text-lg text-brand-gray-medium max-w-2xl mx-auto"><?php the_field("reviews_subtitel"); ?></p>
      <div class="mt-4 h-1 w-24 bg-brand-orange mx-auto rounded-full"></div>
    </div>
    <div class="reviewSwiper swiper">
      <div class="swiper-wrapper">
        <?php
        $quotes = [];
        $rows = get_field('reviews');
          if( $rows ) {
              foreach( $rows as $row ) {
                  $quotes[] = [
                    'quote' => $row['review_tekst'],
                    'author' => $row['review_naam']
                  ];
              }
          }
        $d = 100;
        foreach($quotes as $q): ?>
        <div class="swiper-slide">
          <div class="bg-white p-8 rounded-xl shadow-xl observe-me fade-in" style="--delay: <?php echo $d; ?>ms;">
            <svg class="w-10 h-10 text-brand-green-light mb-4" fill="currentColor" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M6 22 L6 12 Q6 6 12 6 L13 6 L13 10 L12 10 Q10 10 10 12 L10 13 L14 13 L14 22 L6 22 Z M20 22 L20 12 Q20 6 26 6 L27 6 L27 10 L26 10 Q24 10 24 12 L24 13 L28 13 L28 22 L20 22 Z"></path></svg>
            <p class="text-brand-gray-medium italic leading-relaxed mb-6">"<?php echo esc_html($q['quote']); ?>"</p>
            <p class="font-semibold font-heading text-brand-green"><?php echo esc_html($q['author']); ?></p>
          </div>
        </div>
        <?php $d += 100; endforeach; ?>
      </div>
      <div class="swiper-button-prev" aria-label="Vorige review"></div>
      <div class="swiper-button-next" aria-label="Volgende review"></div>
    </div>
  </div>
</section>

<!-- Contact -->
<section id="contact" class="py-16 lg:py-24 bg-white">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="text-center mb-12 lg:mb-16 slide-up">
      <h2 class="text-3xl lg:text-4xl font-heading-speels font-semibold text-brand-green mb-3"><?php the_field("contact_titel"); ?></h2>
      <p class="text-lg text-brand-gray-medium max-w-2xl mx-auto"><?php the_field("contact_subtitel"); ?></p>
      <div class="mt-4 h-1 w-24 bg-brand-orange mx-auto rounded-full"></div>
    </div>
    <div class="max-w-3xl mx-auto bg-brand-cream p-8 md:p-12 rounded-xl shadow-xl observe-me fade-in">
      <?php if ( shortcode_exists('contact-form-7') ) {
        echo do_shortcode('[contact-form-7 id="4902259" title="Contact formulier"]');
      } else { ?>
      <form action="#" method="POST">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
          <div>
            <label for="name" class="block text-sm font-medium text-brand-gray-medium mb-1">Volledige Naam</label>
            <input type="text" name="name" id="name" required class="w-full px-4 py-3 rounded-lg border border-brand-gray-light focus:ring-2 focus:ring-brand-orange focus:border-brand-orange outline-none transition-colors" placeholder="Jan de Boer">
          </div>
          <div>
            <label for="email" class="block text-sm font-medium text-brand-gray-medium mb-1">E-mailadres</label>
            <input type="email" name="email" id="email" required class="w-full px-4 py-3 rounded-lg border border-brand-gray-light focus:ring-2 focus:ring-brand-orange focus:border-brand-orange outline-none transition-colors" placeholder="jan.de.boer@voorbeeld.nl">
          </div>
        </div>
        <div class="mb-6">
          <label for="subject" class="block text-sm font-medium text-brand-gray-medium mb-1">Onderwerp</label>
          <input type="text" name="subject" id="subject" class="w-full px-4 py-3 rounded-lg border border-brand-gray-light focus:ring-2 focus:ring-brand-orange focus:border-brand-orange outline-none transition-colors" placeholder="Bijv. Aanvraag tuinontwerp">
        </div>
        <div class="mb-8">
          <label for="message" class="block text-sm font-medium text-brand-gray-medium mb-1">Bericht</label>
          <textarea name="message" id="message" rows="5" required class="w-full px-4 py-3 rounded-lg border border-brand-gray-light focus:ring-2 focus:ring-brand-orange focus:border-brand-orange outline-none transition-colors" placeholder="Vertel ons meer over uw wensen..."></textarea>
        </div>
        <div>
          <button type="submit" class="w-full bg-brand-orange hover:bg-orange-600 text-white font-medium py-4 px-6 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 transform hover:scale-105 text-lg">Verstuur Bericht</button>
        </div>
      </form>
      <?php } ?>
      <div class="mt-12 text-center space-y-3">
        <p class="text-brand-gray-medium">Of neem direct contact op:</p>
        <!-- <p class="text-brand-gray-medium inline-flex items-center justify-center gap-2">
          <span class="inline-flex items-center gap-2 text-brand-gray-medium">
            <svg aria-hidden="true" class="w-4 h-4 icon-current" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/></svg>
            Vordenseweg 21, 7231 PC Warnsveld
          </span>
        </p> -->
        <p class="text-brand-green font-medium text-lg flex flex-col sm:flex-row sm:items-center sm:justify-center sm:gap-4">
          <a href="tel:0575431693" class="inline-flex items-center hover:text-brand-orange transition-colors">
            <svg aria-hidden="true" class="w-4 h-4 mr-2 icon-current" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1 1 0 01.95-.27 11.72 11.72 0 003.71.59 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.72 11.72 0 00.59 3.71 1 1 0 01-.27.95l-2.2 2.13z"/></svg>
            0575 43 16 93
          </a>
          <a href="mailto:info@luijendijk-hoveniers.nl" class="inline-flex items-center hover:text-brand-orange transition-colors">
            <svg aria-hidden="true" class="w-4 h-4 mr-2 icon-current" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
            info@luijendijk-hoveniers.nl
          </a>
        </p>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
