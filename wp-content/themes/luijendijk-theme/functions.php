<?php
/**
 * Theme setup & assets
 */

if (!defined('ABSPATH')) {
  exit;
}

add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('menus');
  register_nav_menus([
    'primary' => __('Hoofdmenu', 'luijendijk'),
    'footer'  => __('Footermenu', 'luijendijk'),
  ]);
});

add_action('wp_enqueue_scripts', function () {
  // Tailwind CDN
  wp_enqueue_script('tailwindcdn', 'https://cdn.tailwindcss.com', [], null, false);
  $tw_config = "tailwind.config = {
        theme: {
            extend: {
                colors: {
                    'brand-cream': '#FFFBF0',
                    'brand-green': '#5e7063',
                    'brand-green-light': '#b9db15',
                    'brand-orange': '#ff9a3f',
                    'brand-gray-dark': '#1F2937',
                    'brand-gray-medium': '#4B5563',
                    'brand-gray-light': '#E5E7EB',
                    'brand-gray': '#3b3b3b',
                },
                fontFamily: {
                    sans: ['Roboto', 'sans-serif'],
                    heading: ['Poppins', 'sans-serif'],
                }
            }
        }
    };";
  wp_add_inline_script('tailwindcdn', $tw_config, 'after');

  // Swiper CSS & JS
  wp_enqueue_style('swiper-css', 'https://unpkg.com/swiper/swiper-bundle.min.css', [], null);
  wp_enqueue_script('swiper-js', 'https://unpkg.com/swiper/swiper-bundle.min.js', [], null, true);

  // Alpine.js
  wp_enqueue_script('alpine', 'https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js', [], null, true);

  // Theme styles & scripts
  wp_enqueue_style('luijendijk-style', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
  wp_enqueue_script('luijendijk-script', get_template_directory_uri() . '/assets/script.js', [], wp_get_theme()->get('Version'), true);
});

// Allow SVG upload for logos if needed
add_filter('upload_mimes', function ($mimes) {
  $mimes['svg'] = 'image/svg+xml';
  return $mimes;
});

// --- Custom Walker for dropdown menus (supports nested submenus) ---
if (! class_exists('Luijendijk_Walker_Nav')) {
  class Luijendijk_Walker_Nav extends Walker_Nav_Menu
  {

    function start_lvl(&$output, $depth = 0, $args = null)
    {
      $indent = str_repeat("\t", $depth);
      $classes = 'submenu dropdown-menu pl-4 lg:absolute lg:left-0 lg:top-full lg:min-w-[14rem] lg:bg-white lg:shadow-xl lg:rounded-xl lg:border lg:border-brand-gray-light lg:hidden lg:group-hover:block';
      $output .= "\n$indent<ul class=\"$classes\" role=\"menu\">\n";
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
      $indent = ($depth) ? str_repeat("\t", $depth) : '';
      $has_children = in_array('menu-item-has-children', $item->classes ?? [], true);

      $li_classes = [
        'menu-item',
        'relative',
        $has_children ? 'has-children' : '',
        'py-2'
      ];
      $li_class_str = trim(implode(' ', array_filter($li_classes)));

      $output .= "$indent<li class=\"$li_class_str\" role=\"none\">";

      $atts = [];
      $atts['title']  = ! empty($item->attr_title) ? $item->attr_title : '';
      $atts['target'] = ! empty($item->target)     ? $item->target     : '';
      $atts['rel']    = ! empty($item->xfn)        ? $item->xfn        : '';
      $atts['href']   = ! empty($item->url)        ? $item->url        : '';
      $atts['class']  = 'nav-link-hover inline-flex items-center gap-2 text-brand-gray-medium hover:text-brand-orange transition-colors font-semibold';

      $attributes = '';
      foreach ($atts as $attr => $value) {
        if (! empty($value)) {
          $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
          $attributes .= ' ' . $attr . '="' . $value . '"';
        }
      }

      $title = apply_filters('the_title', $item->title, $item->ID);
      $item_output  = '<a' . $attributes . ' role="menuitem">';
      $item_output .= $args->link_before . $title . $args->link_after;
      if ($has_children) {
        $item_output .= '<svg class="w-4 h-4 inline-block lg:mt-[1px]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd"/></svg>';
      }
      $item_output .= '</a>';

      $output .= $item_output;
    }

    function end_el(&$output, $item, $depth = 0, $args = null)
    {
      $output .= "</li>\n";
    }
  }
}

/**
 * Custom Post Type: Projecten + Taxonomy
 */
add_action('init', function () {

  // --- Taxonomy: Projectcategorie ---
  $tax_labels = [
    'name'              => _x('Projectcategorieën', 'taxonomy general name', 'luijendijk'),
    'singular_name'     => _x('Projectcategorie', 'taxonomy singular name', 'luijendijk'),
    'search_items'      => __('Zoek projectcategorieën', 'luijendijk'),
    'all_items'         => __('Alle projectcategorieën', 'luijendijk'),
    'parent_item'       => __('Bovenliggende projectcategorie', 'luijendijk'),
    'parent_item_colon' => __('Bovenliggende projectcategorie:', 'luijendijk'),
    'edit_item'         => __('Bewerk projectcategorie', 'luijendijk'),
    'update_item'       => __('Werk projectcategorie bij', 'luijendijk'),
    'add_new_item'      => __('Nieuwe projectcategorie toevoegen', 'luijendijk'),
    'new_item_name'     => __('Naam nieuwe projectcategorie', 'luijendijk'),
    'menu_name'         => __('Projectcategorieën', 'luijendijk'),
  ];

  register_taxonomy('project_cat', ['project'], [
    'hierarchical'      => true,
    'labels'            => $tax_labels,
    'show_ui'           => true,
    'show_admin_column' => true,
    'show_in_nav_menus' => true,
    'show_in_rest'      => true, // Gutenberg / REST
    'rewrite'           => [
      'slug'         => 'projecten/categorie',
      'with_front'   => false,
      'hierarchical' => true,
    ],
  ]);

  // --- CPT: Projecten ---
  $labels = [
    'name'               => _x('Projecten', 'post type general name', 'luijendijk'),
    'singular_name'      => _x('Project', 'post type singular name', 'luijendijk'),
    'menu_name'          => _x('Projecten', 'admin menu', 'luijendijk'),
    'name_admin_bar'     => _x('Project', 'add new on admin bar', 'luijendijk'),
    'add_new'            => _x('Nieuw project', 'project', 'luijendijk'),
    'add_new_item'       => __('Nieuw project toevoegen', 'luijendijk'),
    'new_item'           => __('Nieuw project', 'luijendijk'),
    'edit_item'          => __('Project bewerken', 'luijendijk'),
    'view_item'          => __('Project bekijken', 'luijendijk'),
    'all_items'          => __('Alle projecten', 'luijendijk'),
    'search_items'       => __('Zoek projecten', 'luijendijk'),
    'parent_item_colon'  => __('Bovenliggende projecten:', 'luijendijk'),
    'not_found'          => __('Geen projecten gevonden.', 'luijendijk'),
    'not_found_in_trash' => __('Geen projecten in prullenbak.', 'luijendijk')
  ];

  register_post_type('project', [
    'labels'             => $labels,
    'public'             => true,
    'publicly_queryable' => true,
    'show_ui'            => true,
    'show_in_menu'       => true,
    'show_in_rest'       => true,          // Gutenberg / REST
    'menu_icon'          => 'dashicons-portfolio',
    'query_var'          => true,
    'rewrite'            => [
      'slug'       => 'projecten',        // /projecten/naam-van-project
      'with_front' => false,
    ],
    'capability_type'    => 'post',
    'map_meta_cap'       => true,
    'has_archive'        => 'projecten',   // /projecten (archief)
    'hierarchical'       => false,
    'menu_position'      => 20,
    'supports'           => [
      'title',
      'editor',
      'excerpt',
      'thumbnail',
      'revisions',
      'custom-fields',
      'page-attributes'
    ],
    'taxonomies'         => ['project_cat'], // koppel de taxonomy
  ]);
}, 10);

/**
 * Zorg dat permalinks werken na activeren/switchen van thema
 * (alleen voor thema’s – in plugins zou je register_activation_hook gebruiken)
 */
add_action('after_switch_theme', function () {
  // Registreer eerst de CPT/tax (init is al geweest, maar we forceren een init-run)
  do_action('init');
  flush_rewrite_rules();
});
add_action('switch_theme', function () {
  flush_rewrite_rules();
});

/**
 * (Optioneel) Extra image size voor project-thumbs
 */
// add_image_size('project-card', 800, 600, true); // uitsnede 4:3

// add_action('pre_get_posts', function ($q) {
//   if (is_admin() || !$q->is_main_query()) return;

//   // /projecten (CPT-archief)
//   if ($q->is_post_type_archive('project')) {
//     $q->set('posts_per_page', 4);
//   }

//   // (optioneel) /projecten/categorie/… (taxonomy-archief)
//   if ($q->is_tax('project_cat')) {
//     $q->set('posts_per_page', 4);
//   }
// });

/**
 * ACF Veldgroepen
 */

if (function_exists('acf_add_options_page')) {
  acf_add_options_page([
    'page_title' => 'Thema instellingen',
    'menu_title' => 'Thema instellingen',
    'menu_slug'  => 'theme-settings',
    'capability' => 'edit_theme_options',
    'redirect'   => false,
  ]);
}

// === Veldgroep: Pagina-secties (Flexible Content) ===
add_action('acf/init', function () {
  if (!function_exists('acf_add_local_field_group')) return;

  acf_add_local_field_group([
    'key' => 'group_pagina_secties',
    'title' => 'Pagina secties',
    'fields' => [
      [
        'key' => 'field_pagina_secties',
        'label' => 'Secties',
        'name' => 'secties',
        'type' => 'flexible_content',
        'button_label' => 'Sectie toevoegen',
        'layouts' => [

          // INTRO (rijke tekst)
          [
            'key' => 'layout_intro',
            'name' => 'intro',
            'label' => 'Intro (Rijke tekst)',
            'display' => 'block',
            'sub_fields' => [
              ['key' => 'intro_heading', 'label' => 'Kop', 'name' => 'kop', 'type' => 'text'],
              ['key' => 'intro_rich', 'label' => 'Tekst', 'name' => 'tekst', 'type' => 'wysiwyg', 'tabs' => 'all', 'toolbar' => 'full', 'media_upload' => 0],
            ],
          ],

          // TWO-COL AFBEELDING + TEKST
          [
            'key' => 'layout_img_text',
            'name' => 'img_text',
            'label' => 'Afbeelding + Tekst (2 kolommen)',
            'display' => 'block',
            'sub_fields' => [
              ['key' => 'it_kop', 'label' => 'Kop', 'name' => 'kop', 'type' => 'text'],
              ['key' => 'it_tekst', 'label' => 'Tekst', 'name' => 'tekst', 'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0],
              ['key' => 'it_img', 'label' => 'Afbeelding', 'name' => 'afbeelding', 'type' => 'image', 'return_format' => 'array'],
              ['key' => 'it_img_pos', 'label' => 'Afbeelding positie', 'name' => 'img_pos', 'type' => 'select', 'choices' => ['left' => 'Links', 'right' => 'Rechts'], 'default_value' => 'right'],
            ],
          ],

          // FEATURE GRID (3 of 6 bullets)
          [
            'key' => 'layout_features',
            'name' => 'features',
            'label' => 'Kenmerken / USP’s',
            'display' => 'block',
            'sub_fields' => [
              ['key' => 'feat_kop', 'label' => 'Kop', 'name' => 'kop', 'type' => 'text'],
              [
                'key' => 'feat_repeater',
                'label' => 'Items',
                'name' => 'items',
                'type' => 'repeater',
                'min' => 3,
                'max' => 12,
                'layout' => 'table',
                'sub_fields' => [
                  ['key' => 'feat_titel', 'label' => 'Titel', 'name' => 'titel', 'type' => 'text'],
                  ['key' => 'feat_tekst', 'label' => 'Tekst', 'name' => 'tekst', 'type' => 'textarea', 'rows' => 2],
                ]
              ],
            ],
          ],

          // FAQ (Accordion)
          [
            'key' => 'layout_faq',
            'name' => 'faq',
            'label' => 'FAQ (Accordion)',
            'display' => 'block',
            'sub_fields' => [
              ['key' => 'faq_kop', 'label' => 'Kop', 'name' => 'kop', 'type' => 'text'],
              [
                'key' => 'faq_items',
                'label' => 'Vragen',
                'name' => 'vragen',
                'type' => 'repeater',
                'sub_fields' => [
                  ['key' => 'faq_vraag', 'label' => 'Vraag', 'name' => 'vraag', 'type' => 'text'],
                  ['key' => 'faq_antwoord', 'label' => 'Antwoord', 'name' => 'antwoord', 'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0],
                ]
              ],
            ],
          ],

          // GALERIJ
          [
            'key' => 'layout_gallery',
            'name' => 'gallery',
            'label' => 'Galerij',
            'display' => 'block',
            'sub_fields' => [
              ['key' => 'gal_kop', 'label' => 'Kop (optioneel)', 'name' => 'kop', 'type' => 'text'],
              ['key' => 'gal_imgs', 'label' => 'Afbeeldingen', 'name' => 'afbeeldingen', 'type' => 'gallery', 'return_format' => 'array'],
              ['key' => 'gal_clickable', 'label' => 'Afbeeldingen aanklikbaar', 'name' => 'klikbaar', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0],
            ],
          ],

          // CTA BAND
          [
            'key' => 'layout_cta',
            'name' => 'cta',
            'label' => 'CTA band',
            'display' => 'block',
            'sub_fields' => [
              ['key' => 'cta_kop', 'label' => 'Kop', 'name' => 'kop', 'type' => 'text'],
              ['key' => 'cta_sub', 'label' => 'Subtekst', 'name' => 'sub', 'type' => 'textarea', 'rows' => 2],
              ['key' => 'cta_label', 'label' => 'Knop label', 'name' => 'label', 'type' => 'text'],
              ['key' => 'cta_url', 'label' => 'Knop URL', 'name' => 'url', 'type' => 'url'],
              ['key' => 'cta_bg', 'label' => 'Achtergrondafbeelding', 'name' => 'bg', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium'],
            ],
          ],
          // --- CONTACT (met CF7 shortcode) ---
          [
            'key' => 'layout_contact_cf7',
            'name' => 'contact_cf7',
            'label' => 'Contact (CF7)',
            'display' => 'block',
            'sub_fields' => [
              ['key' => 'c_kop', 'label' => 'Kop', 'name' => 'kop', 'type' => 'text'],
              ['key' => 'c_sub', 'label' => 'Subtekst', 'name' => 'sub', 'type' => 'textarea', 'rows' => 2],
              ['key' => 'c_cf7', 'label' => 'Contact Form 7 shortcode', 'name' => 'cf7', 'type' => 'text', 'instructions' => 'Bijv. [contact-form-7 id="123" title="Contactformulier"]'],

              // Optioneel: infokolom (adres/telefoon/e-mail/openingstijden)
              ['key' => 'c_show_info', 'label' => 'Toon infokolom', 'name' => 'show_info', 'type' => 'true_false', 'ui' => 1, 'default_value' => 1],
              ['key' => 'c_adres', 'label' => 'Adresblok (WYSIWYG)', 'name' => 'adres', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0, 'conditional_logic' => [['field' => 'c_show_info', 'operator' => '==', 'value' => 1]]],
              ['key' => 'c_tel', 'label' => 'Telefoon', 'name' => 'tel', 'type' => 'text', 'conditional_logic' => [['field' => 'c_show_info', 'operator' => '==', 'value' => 1]]],
              ['key' => 'c_email', 'label' => 'E-mail', 'name' => 'email', 'type' => 'text', 'conditional_logic' => [['field' => 'c_show_info', 'operator' => '==', 'value' => 1]]],
              ['key' => 'c_open', 'label' => 'Openingstijden (optioneel)', 'name' => 'open', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0, 'conditional_logic' => [['field' => 'c_show_info', 'operator' => '==', 'value' => 1]]],

              // Optioneel: kaart
              ['key' => 'c_show_map', 'label' => 'Toon kaart', 'name' => 'show_map', 'type' => 'true_false', 'ui' => 1, 'default_value' => 0],
              ['key' => 'c_map_h', 'label' => 'Kaart hoogte', 'name' => 'map_h', 'type' => 'select', 'choices' => ['48' => 'h-48', '64' => 'h-64', '80' => 'h-80', '96' => 'h-96'], 'default_value' => '64', 'conditional_logic' => [['field' => 'c_show_map', 'operator' => '==', 'value' => 1]]],
            ],
          ],
        ],
      ],
    ],
    'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'page']]],
  ]);

  acf_add_local_field_group([
    'key' => 'group_zwembaden_flag',
    'title' => 'Pagina-instellingen',
    'fields' => [
      [
        'key' => 'field_is_zwembaden',
        'label' => 'Zwembaden gerelateerd',
        'name' => 'is_zwembaden',
        'type' => 'true_false',
        'ui' => 1,
        'default_value' => 0,
        'instructions' => 'Vink aan als deze pagina onderdeel is van de zwembaden-sectie (voor styling).',
      ],
    ],
    'location' => [
      [
        [
          'param' => 'post_type',
          'operator' => '==',
          'value' => 'page',
        ],
      ],
    ],
    'position' => 'side', // toont checkbox in rechterzijbalk
    'style' => 'default',
    'active' => true,
  ]);
  
  acf_add_local_field_group([
  'key' => 'group_page_header_slider',
  'title' => 'Header slider',
  'fields' => [
    [
      'key' => 'field_header_slider',
      'label' => 'Header afbeeldingen (slider)',
      'name' => 'header_slider',
      'type' => 'gallery',
      'return_format' => 'array',
      'preview_size' => 'medium',
      'instructions' => 'Laat leeg om de standaard header slider te gebruiken.',
    ],
  ],
  'location' => [
    [
      [
        'param' => 'post_type',
        'operator' => '==',
        'value' => 'page',
      ],
    ],
  ],
  'position' => 'side',
]);

acf_add_local_field_group([
    'key' => 'group_header_partner_logos',
    'title' => 'Header partner logo’s',
    'fields' => [

      [
        'key' => 'field_partner_logos',
        'label' => 'Partner logo’s in header',
        'name' => 'header_partner_logos',
        'type' => 'repeater',
        'layout' => 'row',
        'button_label' => 'Logo toevoegen',
        'sub_fields' => [

          [
            'key' => 'field_partner_logo_img',
            'label' => 'Logo',
            'name' => 'logo',
            'type' => 'image',
            'return_format' => 'array',
            'preview_size' => 'medium',
          ],

          [
            'key' => 'field_partner_logo_link',
            'label' => 'Link (optioneel)',
            'name' => 'link',
            'type' => 'url',
          ],

        ],
      ],

    ],
    'location' => [
      [
        [
          'param' => 'post_type',
          'operator' => '==',
          'value' => 'page',
        ],
      ],
    ],
    'position' => 'side',
  ]);
 acf_add_local_field_group([
    'key' => 'group_header_slider_defaults',
    'title' => 'Standaard header slider',
    'fields' => [
      [
        'key' => 'field_default_header_slider',
        'label' => 'Standaard header afbeeldingen',
        'name' => 'default_header_slider',
        'type' => 'gallery',
        'return_format' => 'array',
        'preview_size' => 'medium',
      ],
    ],
    'location' => [
      [
        [
          'param' => 'options_page',
          'operator' => '==',
          'value' => 'theme-settings',
        ],
      ],
    ],
  ]);

  acf_add_local_field_group([
    'key' => 'group_footer_reference_logos',
    'title' => 'Footer referenties (logo’s)',
    'fields' => [
      [
        'key' => 'field_footer_reference_logos',
        'label' => 'Referentie logo’s',
        'name' => 'footer_reference_logos',
        'type' => 'gallery',
        'return_format' => 'array',
        'preview_size' => 'medium',
        'instructions' => 'Logo’s die in de footer als slider worden getoond.',
      ],
    ],
    'location' => [
      [
        [
          'param' => 'options_page',
          'operator' => '==',
          'value' => 'theme-settings',
        ],
      ],
    ],
  ]);

});

// In functions.php (heb je eerder van mij gekregen):
wp_enqueue_style('swiper-css', 'https://unpkg.com/swiper/swiper-bundle.min.css', [], null);
wp_enqueue_script('swiper-js', 'https://unpkg.com/swiper/swiper-bundle.min.js', [], null, true);



// add_action('pre_get_posts', function($q){
//     if (is_admin() || !$q->is_main_query()) return;

//     // Detecteer het projectarchief óók tijdens zoeken:
//     $is_project_archive_request =
//         $q->get('post_type') === 'project' ||
//         strpos($_SERVER['REQUEST_URI'], trim(get_post_type_archive_link('project'), '/')) !== false;

//     if ($is_project_archive_request) {
//         $q->set('post_type', 'project');
//         $q->set('posts_per_page', 4);

//         if (isset($_GET['s'])) {
//             $q->set('s', sanitize_text_field($_GET['s']));
//         }
//     }
// });

add_action('pre_get_posts', function($q){

  if (is_admin() || !$q->is_main_query()) return;

  // Detecteer projectarchief (ook bij search)
  $archive_path = trim(parse_url(get_post_type_archive_link('project'), PHP_URL_PATH), '/');
  $request_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

  $is_project_archive =
    $q->is_post_type_archive('project') ||
    $q->get('post_type') === 'project' ||
    strpos($request_path, $archive_path) !== false;

  if (!$is_project_archive) return;

  // Basis
  $q->set('post_type', 'project');
  $q->set('posts_per_page', 4);

  /**
   * 🔍 ZOEKEN
   */
  if (!empty($_GET['s'])) {
    $search = sanitize_text_field($_GET['s']);
    $q->set('s', $search);

    // ACF velden doorzoeken
    $q->set('meta_query', [
      'relation' => 'OR',
      [
        'key'     => 'plaats',
        'value'   => $search,
        'compare' => 'LIKE',
      ],
      [
        'key'     => 'samenvatting',
        'value'   => $search,
        'compare' => 'LIKE',
      ],
      [
        'key'     => 'plaats',
        'compare' => 'NOT EXISTS',
      ],
      [
        'key'     => 'samenvatting',
        'compare' => 'NOT EXISTS',
      ],
    ]);
  }

  /**
   * 🏷️ CATEGORIE FILTER
   */
  if (!empty($_GET['project_cat'])) {
    $q->set('tax_query', [
      [
        'taxonomy' => 'project_cat',
        'field'    => 'slug',
        'terms'    => sanitize_text_field($_GET['project_cat']),
      ],
    ]);
  }
});

add_filter('posts_search', function($search, $wp_query){
    global $wpdb;

    if (is_admin() || !$wp_query->is_main_query()) return $search;

    // Detecteer of dit het projectarchief is (ook tijdens search)
    $is_project_archive_request =
        $wp_query->get('post_type') === 'project' ||
        strpos($_SERVER['REQUEST_URI'], trim(get_post_type_archive_link('project'), '/')) !== false;

    if (
        !$is_project_archive_request ||
        !isset($wp_query->query_vars['s']) ||
        $wp_query->query_vars['s'] === ''
    ) {
        return $search;
    }

    // Zoekterm voorbereiden
    $like = '%' . $wpdb->esc_like($wp_query->query_vars['s']) . '%';

    // Extra ACF velden doorzoekbaar maken
    $search .= $wpdb->prepare("
        OR {$wpdb->posts}.ID IN (
            SELECT post_id
            FROM {$wpdb->postmeta}
            WHERE meta_key IN ('plaats','samenvatting')
            AND meta_value LIKE %s
        )
    ", $like);

    return $search;
}, 10, 2);

function luij_get_header_partner_logos() {
  if (!function_exists('get_field')) return [];
  $logos = get_field('header_partner_logos');
  return is_array($logos) ? $logos : [];
}