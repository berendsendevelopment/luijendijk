<?php
/**
 * Single: Project (detail)
 */
if (!defined('ABSPATH')) exit;
get_header();

// ACF velden (optioneel)
$plaats = function_exists('get_field') ? trim((string) get_field('plaats')) : '';
$intro  = function_exists('get_field') ? (string) get_field('intro') : '';

// Galerij ophalen: ACF gallery 'galerij' (array met afbeeldingen) of fallback: bijlagen
$gallery_items = [];
if (function_exists('get_field')) {
  $acf_gallery = get_field('galerij'); // verwacht een Gallery field
  if (is_array($acf_gallery) && !empty($acf_gallery)) {
    $gallery_items = array_map(function($img){
      return [
        'full' => $img['url'] ?? '',
        'alt'  => $img['alt'] ?? '',
        'thumb'=> isset($img['sizes']['medium']) ? $img['sizes']['medium'] : ($img['url'] ?? ''),
      ];
    }, $acf_gallery);
  }
}
if (empty($gallery_items)) {
  // Fallback: alle image attachments van dit project
  $attachments = get_children([
    'post_parent'    => get_the_ID(),
    'post_type'      => 'attachment',
    'post_mime_type' => 'image',
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
    'numberposts'    => -1,
  ]);
  foreach ($attachments as $att) {
    $full  = wp_get_attachment_image_src($att->ID, 'full');
    $thumb = wp_get_attachment_image_src($att->ID, 'medium');
    $gallery_items[] = [
      'full'  => $full[0] ?? '',
      'thumb' => $thumb[0] ?? ($full[0] ?? ''),
      'alt'   => get_post_meta($att->ID, '_wp_attachment_image_alt', true) ?: get_the_title(),
    ];
  }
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
  <div id="heroSlider" class="absolute inset-0 z-0">
    <div class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-100 heroSlide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/nieuw/GVBF-PDB-WPB-030.jpg'); ?>')"></div>
    <div class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0 heroSlide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/nieuw/tor web-10.jpg'); ?>')"></div>
    <div class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0 heroSlide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/nieuw/wil web-11.jpg'); ?>')"></div>
    <div class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0 heroSlide" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/nieuw/tor web-11.jpg'); ?>')"></div>
  </div>
</header>
<main id="project-single" class="py-12 lg:py-20 bg-white">
  <div class="container mx-auto px-6 lg:px-8 max-w-6xl">

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <!-- Header / Hero -->
      <header class="mb-10 lg:mb-12">
        <h1 class="text-4xl lg:text-5xl font-heading font-semibold text-brand-green mb-3"><?php the_title(); ?></h1>
        <?php if ($plaats) : ?>
          <p class="text-brand-gray-medium"><?php echo esc_html($plaats); ?></p>
        <?php endif; ?>
      </header>

      <?php if (has_post_thumbnail()) : ?>
        <div class="rounded-xl overflow-hidden shadow-lg mb-10">
          <?php the_post_thumbnail('large', ['class' => 'w-full h-auto object-cover']); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($intro)) : ?>
        <div class="text-brand-gray-medium leading-relaxed mb-10">
          <?php echo wp_kses_post(wpautop($intro)); ?>
        </div>
      <?php endif; ?>

      <!-- Galerij -->
      <?php if (!empty($gallery_items)) : ?>
        <section class="mb-12">
          <!-- Grote slider -->
          <div class="swiper projectSwiper rounded-xl overflow-hidden shadow-lg mb-4">
            <div class="swiper-wrapper">
              <?php foreach ($gallery_items as $img) : if (empty($img['full'])) continue; ?>
                <div class="swiper-slide">
                    <img src="<?php echo esc_url($img['full']); ?>" alt="<?php echo esc_attr($img['alt']); ?>" class="w-full h-[420px] md:h-[520px] object-cover" />
                </div>
              <?php endforeach; ?>
            </div>
            <!-- Navigatie -->
            <div class="swiper-button-prev" aria-label="Vorige"></div>
            <div class="swiper-button-next" aria-label="Volgende"></div>
          </div>

          <!-- Thumbnails -->
          <?php if (count($gallery_items) > 1) : ?>
            <div class="swiper projectThumbs">
              <div class="swiper-wrapper">
                <?php foreach ($gallery_items as $img) : if (empty($img['thumb'])) continue; ?>
                  <div class="swiper-slide">
                    <img src="<?php echo esc_url($img['thumb']); ?>" alt="<?php echo esc_attr($img['alt']); ?>" class="w-full h-24 object-cover rounded-md" />
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
        </section>
      <?php endif; ?>

      <!-- Content -->
      <article class="prose max-w-none prose-p:text-brand-gray-medium prose-headings:font-heading prose-headings:text-brand-green">
        <?php the_content(); ?>
      </article>

      <!-- Onderin: categorieën / terug-link -->
      <footer class="mt-12 flex flex-wrap items-center gap-4">
        <?php
          $terms = get_the_terms(get_the_ID(), 'project_cat');
          if ($terms && !is_wp_error($terms)) :
        ?>
          <div class="text-sm text-brand-gray-medium">
            <span class="mr-2">Categorieën:</span>
            <?php
              $out = [];
              foreach ($terms as $t) {
                $out[] = '<a class="underline hover:no-underline" href="'.esc_url(get_term_link($t)).'">'.esc_html($t->name).'</a>';
              }
              echo implode(', ', $out);
            ?>
          </div>
        <?php endif; ?>

        <a class="ml-auto inline-block bg-brand-cream border border-brand-gray-light hover:bg-brand-cream/80 text-brand-green px-4 py-2 rounded-full"
           href="<?php echo esc_url(get_post_type_archive_link('project')); ?>">
           ← Terug naar projecten
        </a>
      </footer>

      <!-- Vorige / Volgende project -->
      <nav class="mt-8 flex justify-between text-brand-orange font-medium">
        <div>
          <?php previous_post_link('%link', '← Vorig project', true, '', 'project_cat'); ?>
        </div>
        <div>
          <?php next_post_link('%link', 'Volgend project →', true, '', 'project_cat'); ?>
        </div>
      </nav>

    <?php endwhile; endif; ?>

  </div>
</main>

<?php
// Swiper initialisatie (maakt gebruik van swiper-css/js die je al in functions.php enqueue't)
add_action('wp_footer', function () {
  if (!is_singular('project')) return; ?>
  <script>
    (function(){
      // Thumbs (alleen als aanwezig)
      var thumbsEl = document.querySelector('.projectThumbs .swiper-wrapper');
      var thumbs;
      if (thumbsEl && thumbsEl.children.length > 0) {
        thumbs = new Swiper('.projectThumbs', {
          slidesPerView: 6,
          spaceBetween: 12,
          watchSlidesProgress: true,
          breakpoints: {
            0:   { slidesPerView: 4 },
            640: { slidesPerView: 6 },
            1024:{ slidesPerView: 8 }
          }
        });
      }

      var main = new Swiper('.projectSwiper', {
        loop: false,
        spaceBetween: 12,
        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        thumbs: thumbs ? { swiper: thumbs } : undefined
      });
    })();
  </script>
<?php }, 100);

get_footer();
