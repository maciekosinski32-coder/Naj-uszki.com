<?php
defined('ABSPATH') || exit;
get_header();
?>
<section class="ne-home-hero">
  <div class="ne-home-copy">
    <span class="ne-kicker"><?php esc_html_e('NAJ£€USZKI.COM • WYSELEKCJONOWANA MODA', 'najeuszki-store'); ?></span>
    <h1><?php esc_html_e('Twój styl. Twoje zasady.', 'najeuszki-store'); ?></h1>
    <p><?php esc_html_e('Odkrywaj ubrania, obuwie i dodatki wybrane z myślą o codziennym stylu.', 'najeuszki-store'); ?></p>
    <a class="ne-button" href="<?php echo esc_url(function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/sklep/')); ?>"><?php esc_html_e('Przejdź do sklepu', 'najeuszki-store'); ?></a>
  </div>
  <div class="ne-home-art" role="img" aria-label="<?php esc_attr_e('Czarno-złota oprawa marki Naj£€uszki', 'najeuszki-store'); ?>"></div>
</section>
<section class="ne-home-section">
  <div class="ne-section-head"><div><span class="ne-kicker"><?php esc_html_e('ODKRYJ KOLEKCJĘ', 'najeuszki-store'); ?></span><h2><?php esc_html_e('Kategorie', 'najeuszki-store'); ?></h2></div></div>
  <div class="ne-category-grid">
    <a href="<?php echo esc_url(home_url('/kategoria-produktu/ubrania/')); ?>"><span>01</span><strong><?php esc_html_e('Ubrania', 'najeuszki-store'); ?></strong><small><?php esc_html_e('Bluzy, koszulki, kurtki', 'najeuszki-store'); ?></small></a>
    <a href="<?php echo esc_url(home_url('/kategoria-produktu/buty/')); ?>"><span>02</span><strong><?php esc_html_e('Buty', 'najeuszki-store'); ?></strong><small><?php esc_html_e('Sneakersy i obuwie', 'najeuszki-store'); ?></small></a>
    <a href="<?php echo esc_url(home_url('/kategoria-produktu/akcesoria/')); ?>"><span>03</span><strong><?php esc_html_e('Akcesoria', 'najeuszki-store'); ?></strong><small><?php esc_html_e('Dodatki do stylizacji', 'najeuszki-store'); ?></small></a>
  </div>
</section>
<section class="ne-home-section ne-featured">
  <div class="ne-section-head"><div><span class="ne-kicker"><?php esc_html_e('WYBRANE DLA CIEBIE', 'najeuszki-store'); ?></span><h2><?php esc_html_e('Najnowsze produkty', 'najeuszki-store'); ?></h2></div>
    <?php if (function_exists('wc_get_page_permalink')) : ?><a class="ne-text-link" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"><?php esc_html_e('Zobacz wszystkie →', 'najeuszki-store'); ?></a><?php endif; ?>
  </div>
  <?php if (class_exists('WooCommerce')) { echo do_shortcode('[products limit="8" columns="4" orderby="date" order="DESC"]'); } else { ?>
    <p class="ne-placeholder"><?php esc_html_e('Po instalacji WooCommerce pojawią się tutaj produkty z katalogu sklepu.', 'najeuszki-store'); ?></p>
  <?php } ?>
</section>
<section class="ne-home-note"><span class="ne-kicker"><?php esc_html_e('NAJ£€USZKI.COM', 'najeuszki-store'); ?></span><h2><?php esc_html_e('Mniej przypadku. Więcej stylu.', 'najeuszki-store'); ?></h2><p><?php esc_html_e('Poznaj kolekcję i wybierz rzeczy, które pasują do Ciebie.', 'najeuszki-store'); ?></p></section>
<?php get_footer(); ?>
