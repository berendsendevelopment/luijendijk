<?php
/* Template Name: Diensten overzicht Template */
if (!defined('ABSPATH')) exit;
get_header();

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
<main class="py-16 lg:py-24 bg-white">
  <div class="container mx-auto px-6 lg:px-8">

    <header class="text-center mb-12 lg:mb-16">
      <h1 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-3"><?php the_title(); ?></h1>
      <p class="text-lg text-brand-gray-medium max-w-2xl mx-auto"><?php echo esc_html( the_content() ); ?></p>
      <div class="mt-4 h-1 w-24 bg-brand-orange mx-auto rounded-full"></div>
    </header>

    <?php
    // --- Query: alle child pages van de huidige pagina ---
    // Paginatie-variabele voor pagina’s: gebruik altijd 'paged'
    $paged = max(1, (int) get_query_var('paged', 1));

    $children = new WP_Query([
      'post_type'      => 'page',
      'post_status'    => 'publish',
      'post_parent'    => get_the_ID(),
      'orderby'        => 'menu_order',
      'order'          => 'ASC',
      'posts_per_page' => 12,            // pas aan naar wens
      'paged'          => $paged,
    ]);
    ?>

    <?php if ( $children->have_posts() ) : ?>
      <div class="lg:grid lg:grid-cols-2 lg:gap-12">
        <?php
        $delay = 100;
        while ( $children->have_posts() ) : $children->the_post();
          $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large');
          if (!$thumb) {
            // Fallback afbeelding (pas pad aan naar jouw thema/beeld)
            $thumb = get_template_directory_uri() . '/images/tuinaanleg-sfeer.jpg';
          }
          // Korte intro: voorkeur voor excerpt, anders een ingekorte content
          $intro = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 26, '…' );
        ?>
        <div class="bg-brand-cream w-full mb-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 observe-me slide-up" style="--delay: <?php echo (int)$delay; ?>ms;">
          <div class="grid md:grid-cols-2 items-stretch">
            <div class="left pr-8 p-8 flex flex-col justify-center">
              <h2 class="text-3xl font-heading font-semibold text-brand-green mb-3">
                <a class="hover:underline" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h2>
              <?php if (!empty($intro)) : ?>
                <p class="text-brand-gray-medium leading-relaxed mb-4"><?php echo esc_html($intro); ?></p>
              <?php endif; ?>
              <a href="<?php the_permalink(); ?>" class="font-medium text-brand-orange hover:text-orange-700 transition-colors group">
                Lees Meer <span class="transform transition-transform duration-200 inline-block group-hover:translate-x-1">&rarr;</span>
              </a>
            </div>
            <div class="right md:pl-8 img_cutoff h-full">
              <a href="<?php the_permalink(); ?>" class="block h-full">
                <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full rounded-lg shadow-md object-cover">
              </a>
            </div>
          </div>
        </div>
        <?php
          $delay += 100;
        endwhile;
        ?>
      </div>

      <?php
      // --- Paginatie ---
      $links = paginate_links([
        'current'   => $paged,
        'total'     => (int) $children->max_num_pages,
        'type'      => 'array',
        'prev_text' => '&larr; Vorige',
        'next_text' => 'Volgende &rarr;',
      ]);
      if (!empty($links)) : ?>
        <nav class="mt-12" role="navigation" aria-label="Diensten paginatie">
          <ul class="flex flex-wrap items-center justify-center gap-2">
            <?php foreach ($links as $link) : ?>
              <li class="list-none">
                <?php
                  $is_current = (strpos($link, 'current') !== false);
                  $classes = $is_current
                    ? 'inline-block px-4 py-2 rounded-full bg-brand-green text-white'
                    : 'inline-block px-4 py-2 rounded-full bg-white text-brand-green border border-brand-gray-light hover:bg-brand-cream';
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
        <p>Er zijn nog geen diensten (subpagina’s) gekoppeld aan deze pagina.</p>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>