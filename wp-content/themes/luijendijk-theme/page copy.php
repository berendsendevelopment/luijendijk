<?php
if (!defined('ABSPATH')) { exit; }
get_header();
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
  <!-- <div class="container mx-auto px-6 lg:px-8 text-center relative z-10">
    <div class="observe-me slide-up">
      <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-heading font-bold text-brand-green mb-6">
        Uw droomtuin, <br><span class="gradient-text">vakkundig gerealiseerd</span>.
      </h1>
    </div>
    <div class="observe-me slide-up delay-100">
      <p class="text-lg md:text-xl text-brand-gray-medium max-w-3xl mx-auto mb-10">
        Luijendijk Hoveniers transformeert uw buitenruimte tot een oase van rust en schoonheid. Van minimalistisch ontwerp tot weelderige natuurzwembaden, wij brengen uw visie tot leven.
      </p>
    </div>
    <div class="observe-me slide-up delay-200">
      <a href="#services" class="bg-brand-green hover:bg-green-700 text-white font-medium py-4 px-10 rounded-full text-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 inline-block">
        Ontdek Onze Expertise
      </a>
    </div>
  </div> -->
  <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 observe-me fade-in delay-500">
    <svg class="w-6 h-6 text-brand-orange animate-bounce" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
      <path d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
    </svg>
  </div>
</header>
    <main id="main" class="flex-grow bg-white">
        <?php
        if (have_posts()) :
        while (have_posts()) : the_post();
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
        endwhile;
        else :
        ?>
        <p><?php esc_html_e('Sorry, no posts matched your criteria.'); ?></p>
        <?php
        endif;
        ?>
    </main>
<?php
get_footer();
?>