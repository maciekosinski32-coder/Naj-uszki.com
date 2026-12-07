<?php
defined('ABSPATH') || exit;
get_header('shop');
do_action('woocommerce_before_main_content');
?>
<header class="woocommerce-products-header">
  <h1 class="ne-title"><?php woocommerce_page_title(); ?></h1>
  <?php do_action('woocommerce_archive_description'); ?>
</header>
<?php if (woocommerce_product_loop()) : ?>
  <?php do_action('woocommerce_before_shop_loop'); ?>
  <?php woocommerce_product_loop_start(); ?>
    <?php if (wc_get_loop_prop('total')) : while (have_posts()) : the_post(); ?>
      <?php do_action('woocommerce_shop_loop'); ?>
      <?php wc_get_template_part('content', 'product'); ?>
    <?php endwhile; endif; ?>
  <?php woocommerce_product_loop_end(); ?>
  <?php do_action('woocommerce_after_shop_loop'); ?>
<?php else : ?>
  <?php do_action('woocommerce_no_products_found'); ?>
<?php endif; ?>
<?php do_action('woocommerce_after_main_content'); ?>
<?php get_footer('shop'); ?>
