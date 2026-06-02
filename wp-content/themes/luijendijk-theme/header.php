<?php
if (!defined('ABSPATH')) {
  exit;
}
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
  <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/style.css'); ?>" type="text/css">
</head>

<body <?php body_class('antialiased'); ?> <?php if (get_field('is_zwembaden')): ?> id="zwemmen" <?php endif; ?>>
  <header class="min-h-0">
    <!-- Navigation -->
    <nav id="mainNav" class="fixed top-4 left-0 right-0 z-30 py-4 md:pt-0">
      <div class="contactBar mb-6 hidden" id="contactBar">
        <div class="container mx-auto px-6 lg:px-8">
          <ul class="md:flex justify-end md:space-x-4 text-sm">
            <li><img src="<?php echo esc_url(get_template_directory_uri() . '/images/icons/locatie_dark.png'); ?>" alt="" class="mr-2" style="font-weight: 500;"><a href="https://goo.gl/maps/o2E3HGnfDokZ6kFd9" target="_blank" class="hover:text-brand-orange">Vordenseweg 21, 7231 PC Warnsveld</a></li>
            <li><img src="<?php echo esc_url(get_template_directory_uri() . '/images/icons/mail_dark.png'); ?>" alt="" class="mr-2"><a href="mailto:info@luijendijk-hoveniers.nl" class="hover:text-brand-orange">info@luijendijk-hoveniers.nl</a></li>
            <li><img src="<?php echo esc_url(get_template_directory_uri() . '/images/icons/telefoon_dark.png'); ?>" alt="" class="mr-2"><a href="tel:0575431693" class="hover:text-brand-orange">0575 43 16 93</a></li>
            <li>
              <div class="flex space-x-2 items-center">
                <a href="https://www.facebook.com/hoveniersluijendijk/" target="_blank" aria-label="Facebook" class="text-gray transition-colors fb-icon">
                  <svg class="w-4 h-4 minimal-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z" />
                  </svg>
                </a>
                <a href="https://www.instagram.com/luijendijkhoveniers/" target="_blank" aria-label="Instagram" class="text-gray insta-icon transition-colors" style="margin-left:3px;">
                  <svg class="w-4 h-4 minimal-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.069-4.85.069-3.204 0-3.584-.012-4.849-.069-3.224-.148-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4s1.791-4 4-4 4 1.79 4 4-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                  </svg>
                </a>
                <a href="https://www.linkedin.com/company/luijendijk-hoveniers/" target="_blank" aria-label="LinkedIn" class="text-gray linkd-icon transition-colors">
                  <svg class="w-4 h-4 minimal-icon" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.982 0h-4.968v16h4.969v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.988v-10.131c0-7.88-8.922-7.593-11.018-3.714v-2.155z" />
                  </svg>
                </a>
              </div>
            </li>
          </ul>
        </div>
      </div>
      <div class="container mx-auto px-6 lg:px-8 flex justify-between items-center">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="text-2xl font-heading font-semibold text-brand-green hover:text-brand-green-light transition-colors">
          <?php if (get_field('is_zwembaden')): ?>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/luijendijk_zwembaden_logo_liggend.png'); ?>"
              style="
                max-width: 250px;
            " class="logo_luijendijk" id="logo_luijendijk">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo_luijendijkzw_wit.png'); ?>"
              style="
                max-width: 250px;
            " class="logo_luijendijk" id="logo_luijendijk_wit">
          <?php else: ?>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/luijendijk-logo.png'); ?>"
              style="
                max-width: 250px;
            " class="logo_luijendijk" id="logo_luijendijk">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo_luijendijk_wit.png'); ?>"
              style="
                max-width: 250px;
            " class="logo_luijendijk" id="logo_luijendijk_wit">
          <?php endif; ?>

        </a>
        <div class="hidden space-x-8 items-center uppercase" id="desktopMenu">
          <?php
          wp_nav_menu([
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'lg:flex lg:space-x-4 items-center uppercase relative group font-bold',
            'depth'          => 3,
            'walker'         => new Luijendijk_Walker_Nav(),
          ]);
          ?>
          <?php if (get_field('is_zwembaden')): ?>
            <a href="<?php echo esc_url(home_url('/')); ?>proefduik-aanvragen" class="bg-brand-orange hover:bg-orange-600 text-white font-medium py-2 px-5 rounded-full shadow-md hover:shadow-lg transition-all duration-300 transform hover:scale-105">Proefduik Aanvragen</a>
          <?php else: ?>
            <a href="<?php echo esc_url(home_url('/')); ?>offerte-aanvragen" class="bg-brand-orange hover:bg-orange-600 text-white font-medium py-2 px-5 rounded-full shadow-md hover:shadow-lg transition-all duration-300 transform hover:scale-105">Offerte Aanvragen</a>
          <?php endif; ?>
        </div>
        <div class="lg:hidden">
          <button id="mobileMenuButton" aria-label="Open menu" class="text-brand-green focus:outline-none">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
            </svg>
          </button>
        </div>
      </div>
    </nav>
    <!-- Mobile Menu -->
    <div id="mobileMenu" class="fixed inset-0 bg-brand-cream z-40 transform translate-x-full transition-transform duration-300 ease-in-out lg:hidden">
      <div class="flex justify-end p-6">
        <button id="closeMobileMenuButton" aria-label="Sluit menu" class="text-brand-green focus:outline-none">
          <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      <div class="flex flex-col items-center justify-center h-full space-y-8 -mt-16 uppercase">
        <?php
        wp_nav_menu([
          'theme_location' => 'primary',
          'container'      => false,
          'menu_class'     => 'mobile-nav flex flex-col gap-4 text-center',
          'depth'          => 3,
          'walker'         => new Luijendijk_Walker_Nav(),
        ]);
        ?>
        <a href="<?php echo esc_url(home_url('/')); ?>offerte-aanvragen" class="mt-4 bg-brand-orange hover:bg-orange-600 text-white font-medium py-3 px-8 rounded-full text-lg shadow-md hover:shadow-lg transition-all duration-300 transform hover:scale-105">Offerte Aanvragen</a>
        <ul class="md:flex justify-center md:space-x-4 text-l mobContactBar items-center text-center">
          <li class="mt-2"><img src="<?php echo esc_url(get_template_directory_uri() . '/images/icons/locatie_dark.png'); ?>" alt="" class="mr-2">Vordenseweg 21, 7231 PC Warnsveld</li>
          <li class="mt-2"><img src="<?php echo esc_url(get_template_directory_uri() . '/images/icons/mail_dark.png'); ?>" alt="" class="mr-2"><a href="mailto:info@luijendijk-hoveniers.nl">info@luijendijk-hoveniers.nl</a></li>
          <li class="mt-2"><img src="<?php echo esc_url(get_template_directory_uri() . '/images/icons/telefoon_dark.png'); ?>" alt="" class="mr-2"><a href="tel:0575431693">0575 43 16 93</a></li>
        </ul>
      </div>
    </div>
  </header>