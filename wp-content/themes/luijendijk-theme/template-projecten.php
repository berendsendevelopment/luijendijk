<?php
/* Template Name: Projecten overzicht Template */
if (!defined('ABSPATH')) exit;
get_header();

// --- Paginering variabele ---
$paged = get_query_var('paged') ? (int) get_query_var('paged') : 1;

// --- Eigen query voor 8 items per pagina ---
$projects = new WP_Query([
  'post_type'      => 'project',
  'post_status'    => 'publish',
  'posts_per_page' => 8,
  'paged'          => $paged,
  'orderby'        => 'date',
  'order'          => 'DESC',
]);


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
</header>
<main id="projects-archive" class="py-16 lg:py-24 bg-white">
  <div class="container mx-auto px-6 lg:px-8">
    <!-- Titel / Intro -->
    <div class="text-center mb-12 lg:mb-16">
      <h1 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-3">
        Projecten
      </h1>
      <p class="text-lg text-brand-gray-medium max-w-2xl mx-auto">
        Een selectie van ons vakmanschap. Blader door onze projecten.
      </p>
      <div class="mt-4 h-1 w-24 bg-brand-orange mx-auto rounded-full"></div>
    </div>

    <?php if ( $projects->have_posts() ) : ?>
      <!-- Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
        <?php while ( $projects->have_posts() ) : $projects->the_post(); ?>
          <?php
            // Afbeelding
            $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
            if (!$thumb) {
              // Fallback (optioneel: vervang door je eigen placeholder)
              $thumb = get_template_directory_uri() . '/images/zwemvijver_voorbeeld-11-p-1080.jpeg';
            }

            // Subtitle (plaats of categorie)
            // 1) ACF veld 'plaats' als die bestaat, anders
            $plaats = function_exists('get_field') ? trim((string) get_field('plaats')) : '';
            // 2) of eerste project_cat termnaam
            if ($plaats === '') {
              $terms = get_the_terms(get_the_ID(), 'project_cat');
              if ($terms && !is_wp_error($terms)) {
                $plaats = esc_html($terms[0]->name);
              }
            }
          ?>
          <article class="group rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-shadow duration-300 bg-white">
            <a href="<?php the_permalink(); ?>" class="block">
              <div class="w-full h-64 md:h-80 bg-brand-gray-light flex items-center justify-center text-brand-gray-medium">
                <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover">
              </div>
            </a>
            <div class="p-6">
              <h2 class="text-xl font-heading font-semibold text-brand-green mb-2">
                <a class="hover:underline" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h2>
              <?php if ($plaats) : ?>
                <p class="text-brand-gray-medium text-sm mb-4"><?php echo esc_html($plaats); ?></p>
              <?php endif; ?>
              <a href="<?php the_permalink(); ?>" class="font-medium text-brand-orange hover:text-orange-700 transition-colors">
                Bekijk Project &rarr;
              </a>
            </div>
          </article>
        <?php endwhile; ?>
      </div>

      <!-- Paginatie -->
      <?php
      $big = 999999999; // unieke placeholder
      $links = paginate_links([
        'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format'    => '?paged=%#%',
        'current'   => max(1, $paged),
        'total'     => (int) $projects->max_num_pages,
        'type'      => 'array',
        'prev_text' => '&larr; Vorige',
        'next_text' => 'Volgende &rarr;',
      ]);
      ?>

      <?php if ( !empty($links) && is_array($links) ) : ?>
        <nav class="mt-12" role="navigation" aria-label="Projecten paginatie">
          <ul class="flex flex-wrap items-center justify-center gap-2">
            <?php foreach ( $links as $link ) : ?>
              <li class="list-none">
                <?php
                  // Kleine Tailwind-styling injectie
                  // Markeer current page
                  $is_current = (strpos($link, 'current') !== false);
                  $classes = $is_current
                    ? 'inline-block px-4 py-2 rounded-full bg-brand-green text-white'
                    : 'inline-block px-4 py-2 rounded-full bg-white text-brand-green border border-brand-gray-light hover:bg-brand-cream';
                  // Voeg classes toe in de anchor of span
                  if ( preg_match('/<a[^>]*>/', $link) ) {
                    echo preg_replace('/<a([^>]*)>/', '<a$1 class="'.$classes.'">', $link);
                  } else {
                    echo preg_replace('/<span([^>]*)>/', '<span$1 class="'.$classes.'">', $link);
                  }
                ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </nav>
      <?php endif; ?>

      <?php wp_reset_postdata(); ?>
    <?php else : ?>
      <div class="text-center text-brand-gray-medium">
        <p>Er zijn nog geen projecten gepubliceerd.</p>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
