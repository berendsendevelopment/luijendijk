<?php
/* Template Name: Projecten overzicht Template */
if (!defined('ABSPATH')) exit;
get_header();

// // --- Paginering variabele ---
// $paged = get_query_var('paged') ? (int) get_query_var('paged') : 1;

// // --- Eigen query voor 8 items per pagina ---
// $projects = new WP_Query([
//   'post_type'      => 'project',
//   'post_status'    => 'publish',
//   'posts_per_page' => 4,
//   'paged'          => $paged,
//   'orderby'        => 'date',
//   'order'          => 'DESC',
// ]);
?>
<!-- Hero Section -->
<header class="min-h-80 flex items-center justify-center pt-24 pb-16 bg-brand-cream relative overflow-hidden">
  <div class="absolute inset-0 opacity-10">
    <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="subtleGrid" width="80" height="80" patternUnits="userSpaceOnUse"><path d="M 80 0 L 0 0 0 80" fill="none" stroke="#E5E7EB" stroke-width="0.5" /></pattern></defs>
      <rect width="100%" height="100%" fill="url(#subtleGrid)" />
    </svg>
  </div>
  <div id="heroSlider" class="absolute inset-0 z-0">
    <div class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-100 heroSlide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/nieuw/GVBF-PDB-WPB-030.jpg'); ?>')"></div>
    <div class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0 heroSlide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/nieuw/tor web-10.jpg'); ?>')"></div>
    <div class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0 heroSlide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/nieuw/wil web-11.jpg'); ?>')"></div>
    <div class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0 heroSlide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/nieuw/tor web-11.jpg'); ?>')"></div>
  </div>
</header>
<main id="projects-archive" class="py-16 lg:py-24 bg-white">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="text-center mb-12 lg:mb-16">
      <h1 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-3">Projecten</h1>
      <p class="text-lg text-brand-gray-medium max-w-2xl mx-auto mb-4">Een selectie van ons vakmanschap.</p>
     
      <!-- Zoekformulier -->
       <?php
        $current_term = isset($_GET['project_cat']) ? sanitize_text_field($_GET['project_cat']) : '';
        $terms = get_terms([
          'taxonomy'   => 'project_cat',
          'hide_empty' => true,
        ]);
      ?>

      <form method="get" action="<?php echo esc_url( get_post_type_archive_link('project') ); ?>" class="mb-10 max-w-3xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-4">

      <!-- Zoekveld -->
      <label for="project-search" class="sr-only">Zoeken</label>
        <div class="flex items-center border border-brand-gray-light rounded-full overflow-hidden shadow-sm focus-within:ring-2 focus-within:ring-brand-orange transition">
          <input
            type="text"
            id="project-search"
            name="s"
            value="<?php echo get_search_query(); ?>"
            placeholder="Zoek projecten..."
            class="flex-1 px-4 py-2 text-brand-gray-dark placeholder-brand-gray-medium focus:outline-none"
          >
          <!-- <button type="submit" class="bg-brand-orange text-white px-5 py-2 hover:bg-orange-600 transition" style="min-height:40px">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.6 3.6a7.5 7.5 0 0013.05 13.05z"/>
            </svg>
          </button> -->
        </div>
      <!-- Categorie filter -->
      <select
        name="project_cat"
        class="w-full rounded-full border border-brand-gray-light px-4 py-2 focus:outline-none focus:ring-2 focus:ring-brand-orange"
      >
        <option value="">Alle categorieën</option>
        <?php foreach ($terms as $term): ?>
          <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($current_term, $term->slug); ?>>
            <?php echo esc_html($term->name); ?>
          </option>
        <?php endforeach; ?>
      </select>

      <!-- Submit -->
      <button
        type="submit"
        class="bg-brand-orange text-white rounded-full px-6 py-2 font-medium hover:bg-orange-600 transition"
      >
        Filter
      </button>

      </form>
      <!-- <form method="get" action="<?php echo esc_url( get_post_type_archive_link('project') ); ?>" class="max-w-md mx-auto mb-5 mt-5">
        <label for="project-search" class="sr-only">Zoeken</label>
        <div class="flex items-center border border-brand-gray-light rounded-full overflow-hidden shadow-sm focus-within:ring-2 focus-within:ring-brand-orange transition">
          <input
            type="text"
            id="project-search"
            name="s"
            value="<?php echo get_search_query(); ?>"
            placeholder="Zoek projecten..."
            class="flex-1 px-4 py-2 text-brand-gray-dark placeholder-brand-gray-medium focus:outline-none"
          >
          <button type="submit" class="bg-brand-orange text-white px-5 py-2 hover:bg-orange-600 transition" style="min-height:40px">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.6 3.6a7.5 7.5 0 0013.05 13.05z"/>
            </svg>
          </button>
        </div>
      </form> -->

       <div class="mt-4 h-1 w-24 bg-brand-orange mx-auto rounded-full"></div>
    </div>

    <?php if (have_posts()) : ?>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
        <?php while (have_posts()) : the_post(); ?>
          <?php
            $thumb = get_the_post_thumbnail_url(get_the_ID(), 'large') ?: get_template_directory_uri().'/images/zwemvijver_voorbeeld-11-p-1080.jpeg';
            $plaats = function_exists('get_field') ? trim((string) get_field('plaats')) : '';
            if ($plaats === '') {
              $terms = get_the_terms(get_the_ID(), 'project_cat');
              if ($terms && !is_wp_error($terms)) $plaats = esc_html($terms[0]->name);
            }
          ?>
          <article class="group rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-shadow duration-300 bg-white">
            <a href="<?php the_permalink(); ?>" class="block">
              <div class="w-full h-64 md:h-80 bg-brand-gray-light">
                <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover">
              </div>
            </a>
            <div class="p-6">
              <h2 class="text-xl font-heading font-semibold text-brand-green mb-2">
                <a class="hover:underline" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h2>
              <?php if ($plaats): ?><p class="text-brand-gray-medium text-sm mb-4"><?php echo esc_html($plaats); ?></p><?php endif; ?>
              <a href="<?php the_permalink(); ?>" class="font-medium text-brand-orange hover:text-orange-700 transition-colors">Bekijk Project &rarr;</a>
            </div>
          </article>
        <?php endwhile; ?>
      </div>

      <?php
      global $wp_query;
      $links = paginate_links([
        'current'   => max(1, get_query_var('paged')),
        'total'     => (int) $wp_query->max_num_pages,
        'type'      => 'array',
        // Laat WP mooi "projecten/page/2/" maken bij pretty permalinks
        'prev_text' => '&larr; Vorige',
        'next_text' => 'Volgende &rarr;',
      ]);
      ?>

      <?php if (!empty($links)) : ?>
        <nav class="mt-12" role="navigation" aria-label="Projecten paginatie">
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

    <?php else : ?>
      <div class="text-center text-brand-gray-medium">
        <p>Er zijn nog geen projecten gepubliceerd.</p>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>