
<?php
if (!defined('ABSPATH')) { exit; }
get_header();
?>

<!-- Hero Section -->
<header class="min-h-screen flex items-center justify-center pt-24 pb-16 bg-brand-cream relative overflow-hidden">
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
  <div class="container mx-auto px-6 lg:px-8 text-center relative z-10">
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
  </div>
  <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 observe-me fade-in delay-500">
    <svg class="w-6 h-6 text-brand-orange animate-bounce" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
      <path d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
    </svg>
  </div>
</header>

<!-- Services Section -->
<section id="services" class="py-16 lg:py-24 bg-white">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="text-center mb-12 lg:mb-16 observe-me slide-up">
      <h2 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-3">Onze Diensten</h2>
      <p class="text-lg text-brand-gray-medium max-w-2xl mx-auto">Expertise in elk aspect van tuinontwerp, aanleg en onderhoud.</p>
      <div class="mt-4 h-1 w-24 bg-brand-orange mx-auto rounded-full"></div>
    </div>

    <div class="lg:grid lg:grid-cols-2 lg:gap-12">
      <!-- Service Cards replicated as in the static version; update image paths as needed -->
      <?php
      $services = [
        ['title'=>'Tuinontwerp','desc'=>'Creatieve en functionele ontwerpen die perfect aansluiten bij uw wensen en de omgeving. Elk ontwerp is uniek en op maat gemaakt.','img'=>'images/nieuw/GVBF-PDB-WPB-005.jpg'],
        ['title'=>'Tuinaanleg','desc'=>'Vakkundige realisatie van uw tuinontwerp door onze ervaren hoveniers. Wij gebruiken duurzame materialen en zorgen voor perfectie.','img'=>'images/tuinaanleg-sfeer.jpg'],
        ['title'=>'Tuinonderhoud','desc'=>'Zorgeloos genieten van een prachtige tuin het hele jaar door. Wij bieden onderhoudscontracten op maat voor particulieren en bedrijven.','img'=>'images/tuin-1-min.jpg'],
        ['title'=>'Natuurzwembaden','desc'=>'Ervaar de luxe van zwemmen in natuurlijk, helder water. Wij zijn specialisten in Biotop natuurzwembaden en zwemvijvers.','img'=>'images/nieuw/zij web.jpg'],
        ['title'=>'Landgoederen','desc'=>'Vakkundig beheer en inrichting van grote landgoederen met oog voor historie, natuur en functionaliteit.','img'=>'images/Natuurzwembad-4-p-800.jpeg'],
        ['title'=>'Bedrijfstuinen','desc'=>'Representatieve en duurzame buitenruimtes voor bedrijven. Wij zorgen voor een verzorgde uitstraling die past bij uw merk.','img'=>'images/Natuurzwembad-4-p-800.jpeg'],
        ['title'=>'Instellingstuinen','desc'=>'Groene omgevingen die rust, veiligheid en toegankelijkheid bieden aan bewoners, cliënten en bezoekers.','img'=>'images/Natuurzwembad-4-p-800.jpeg'],
        ['title'=>'Boomverzorging','desc'=>'Deskundige zorg voor bomen in elke levensfase. Wij bieden snoei, onderhoud en veiligheid met respect voor boomgezondheid.','img'=>'images/Natuurzwembad-4-p-800.jpeg'],
      ];
      $delay = 100;
      foreach ($services as $s):
      ?>
      <div class="bg-brand-cream w-full mb-8 rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 observe-me slide-up" style="--delay: <?php echo $delay; ?>ms;">
        <div class="md:flex">
          <div class="left w-full lg:w-1/2 pr-8 p-8">
            <h3 class="text-3xl font-heading font-semibold text-brand-green mb-3"><?php echo esc_html($s['title']); ?></h3>
            <p class="text-brand-gray-medium leading-relaxed mb-4"><?php echo esc_html($s['desc']); ?></p>
            <a href="#" class="font-medium text-brand-orange hover:text-orange-700 transition-colors group">Lees Meer <span class="transform transition-transform duration-200 inline-block group-hover:translate-x-1">&rarr;</span></a>
          </div>
          <div class="right w-full lg:w-1/2 md:pl-8 img_cutoff">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/' . $s['img']); ?>" alt="" class="w-full h-full rounded-lg shadow-md">
          </div>
        </div>
      </div>
      <?php $delay += 100; endforeach; ?>
    </div>
  </div>
</section>

<!-- Featured Projects Section -->
<section id="projects" class="py-16 lg:py-24 bg-brand-cream">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="text-center mb-12 lg:mb-16 observe-me slide-up">
      <h2 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-3">Inspirerende Projecten</h2>
      <p class="text-lg text-brand-gray-medium max-w-2xl mx-auto">Een glimp van ons vakmanschap en de dromen die we hebben gerealiseerd.</p>
      <div class="mt-4 h-1 w-24 bg-brand-orange mx-auto rounded-full"></div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
      <div class="group rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-shadow duration-300 observe-me slide-left">
        <div class="w-full h-64 md:h-80 bg-brand-gray-light flex items-center justify-center text-brand-gray-medium">
          <img src="<?php echo esc_url( get_template_directory_uri() . '/images/zwemvijver_voorbeeld-11-p-1080.jpeg'); ?>" alt="" class="w-full h-full object-cover">
        </div>
        <div class="p-6 bg-white">
          <h3 class="text-xl font-heading font-semibold text-brand-green mb-2">Moderne Stadstuin met Natuurlijke Elementen</h3>
          <p class="text-brand-gray-medium text-sm mb-4">Warnsveld</p>
          <a href="#" class="font-medium text-brand-orange hover:text-orange-700 transition-colors">Bekijk Project &rarr;</a>
        </div>
      </div>
      <div class="group rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-shadow duration-300 observe-me slide-right">
        <div class="w-full h-64 md:h-80 bg-brand-gray-light flex items-center justify-center text-brand-gray-medium">
          <img src="<?php echo esc_url( get_template_directory_uri() . '/images/Zwemvijver-7-p-1080.jpeg'); ?>" alt="" class="w-full h-full object-cover">
        </div>
        <div class="p-6 bg-white">
          <h3 class="text-xl font-heading font-semibold text-brand-green mb-2">Landelijke Zwemvijver en Ecologische Tuin</h3>
          <p class="text-brand-gray-medium text-sm mb-4">Zutphen</p>
          <a href="#" class="font-medium text-brand-orange hover:text-orange-700 transition-colors">Bekijk Project &rarr;</a>
        </div>
      </div>
    </div>
    <div class="text-center mt-12 observe-me fade-in">
      <a href="#" class="bg-brand-green hover:bg-green-700 text-white font-medium py-3 px-8 rounded-full shadow-md hover:shadow-lg transition-all duration-300 transform hover:scale-105">Alle Projecten</a>
    </div>
  </div>
</section>

<!-- About Section -->
<section id="about" class="py-16 lg:py-24 bg-white">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
      <div class="lg:w-1/2 observe-me slide-left">
        <div class="w-full aspect-square max-w-md mx-auto lg:max-w-none bg-brand-gray-light rounded-xl shadow-xl flex items-center justify-center text-brand-gray-medium">
          <img src="<?php echo esc_url( get_template_directory_uri() . '/images/robert-en-marcel-luijendijk-hoveniers.jpg'); ?>" alt="" class="w-full h-full object-cover rounded-xl">
        </div>
      </div>
      <div class="lg:w-1/2 text-center lg:text-left observe-me slide-right">
        <h2 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-4">Even Kennismaken</h2>
        <div class="mb-6 h-1 w-20 bg-brand-orange rounded-full lg:mx-0 mx-auto"></div>
        <p class="text-lg text-brand-gray-medium mb-4 leading-relaxed">
          Al meer dan 40 jaar is Luijendijk Hoveniers een begrip in de Achterhoek. Onder leiding van Robert Wijnhoven en Marcel Blom, beiden met meer dan 25 jaar ervaring binnen het bedrijf, zetten wij de traditie van degelijkheid, betrouwbaarheid en vakmanschap voort.
        </p>
        <p class="text-lg text-brand-gray-medium mb-6 leading-relaxed">
          Samen met ons team van 27 gepassioneerde vakmensen streven we ernaar om elke tuin uniek te maken, met persoonlijke aandacht en heldere afspraken.
        </p>
        <a href="#" class="bg-brand-orange hover:bg-orange-600 text-white font-medium py-3 px-8 rounded-full shadow-md hover:shadow-lg transition-all duration-300 transform hover:scale-105">Meer Over Ons Team</a>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="py-16 lg:py-24 bg-brand-cream">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="text-center mb-12 lg:mb-16 observe-me slide-up">
      <h2 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-3">Wat Onze Klanten Zeggen</h2>
      <p class="text-lg text-brand-gray-medium max-w-2xl mx-auto">Uw tevredenheid is onze grootste beloning.</p>
      <div class="mt-4 h-1 w-24 bg-brand-orange mx-auto rounded-full"></div>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php
      $quotes = [
        ['"Fantastisch werk geleverd! Onze tuin is een droom geworden. Professioneel, vriendelijk en met oog voor detail. Een absolute aanrader."', 'Fam. Jansen, Warnsveld'],
        ['"De aanleg van onze natuurzwemvijver overtrof alle verwachtingen. Luijendijk Hoveniers dacht mee en leverde topkwaliteit."', 'Dhr. de Vries, Zutphen'],
        ['"Regelmatig onderhoud wordt perfect uitgevoerd. Onze tuin ligt er altijd piekfijn bij dankzij het team van Luijendijk."', 'Mw. Pietersen, Lochem'],
      ];
      $d = 100;
      foreach($quotes as $q): ?>
      <div class="bg-white p-8 rounded-xl shadow-xl observe-me fade-in" style="--delay: <?php echo $d; ?>ms;">
        <svg class="w-10 h-10 text-brand-green-light mb-4" fill="currentColor" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"><path d="M6 22 L6 12 Q6 6 12 6 L13 6 L13 10 L12 10 Q10 10 10 12 L10 13 L14 13 L14 22 L6 22 Z M20 22 L20 12 Q20 6 26 6 L27 6 L27 10 L26 10 Q24 10 24 12 L24 13 L28 13 L28 22 L20 22 Z"></path></svg>
        <p class="text-brand-gray-medium italic leading-relaxed mb-6"><?php echo esc_html($q[0]); ?></p>
        <p class="font-semibold font-heading text-brand-green"><?php echo esc_html($q[1]); ?></p>
      </div>
      <?php $d += 100; endforeach; ?>
    </div>
  </div>
</section>

<!-- Contact -->
<section id="contact" class="py-16 lg:py-24 bg-white">
  <div class="container mx-auto px-6 lg:px-8">
    <div class="text-center mb-12 lg:mb-16 observe-me slide-up">
      <h2 class="text-3xl lg:text-4xl font-heading font-semibold text-brand-green mb-3">Klaar om uw Droomtuin te Realiseren?</h2>
      <p class="text-lg text-brand-gray-medium max-w-2xl mx-auto">Neem contact op voor een vrijblijvend gesprek of een offerte op maat.</p>
      <div class="mt-4 h-1 w-24 bg-brand-orange mx-auto rounded-full"></div>
    </div>
    <div class="max-w-3xl mx-auto bg-brand-cream p-8 md:p-12 rounded-xl shadow-xl observe-me fade-in">
      <?php if ( shortcode_exists('contact-form-7') ) {
        echo do_shortcode('[contact-form-7 id=\"1\" title=\"Contact\"]');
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
      <div class="mt-12 text-center">
        <p class="text-brand-gray-medium mb-2">Of neem direct contact op:</p>
        <p class="text-brand-green font-medium text-lg">
          <a href="tel:0575431693" class="hover:text-brand-orange transition-colors">0575 43 16 93</a> |
          <a href="mailto:info@luijendijk-hoveniers.nl" class="hover:text-brand-orange transition-colors">info@luijendijk-hoveniers.nl</a>
        </p>
        <p class="text-brand-gray-medium mt-1">Vordenseweg 21, 7231 PC Warnsveld</p>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
