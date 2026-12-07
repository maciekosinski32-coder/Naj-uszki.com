<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="ne-top"><?php esc_html_e('Wyselekcjonowana moda • Polska i Unia Europejska', 'najeuszki-store'); ?></div>
<header class="ne-header">
  <div class="ne-header-inner">
    <a class="ne-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Strona główna Naj£€uszki.com', 'najeuszki-store'); ?>">
      <?php if (has_custom_logo()) { the_custom_logo(); } else { echo esc_html('Naj£€uszki.com'); } ?>
    </a>
    <nav class="ne-nav" aria-label="<?php esc_attr_e('Menu główne', 'najeuszki-store'); ?>">
      <?php wp_nav_menu(array('theme_location' => 'primary', 'container' => false, 'fallback_cb' => false)); ?>
    </nav>
    <div class="ne-actions"><?php najeuszki_store_cart_link(); ?></div>
  </div>
</header>
<main class="ne-main"><div class="ne-container">
