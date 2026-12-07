<?php get_header(); ?>
<?php if (have_posts()) : ?>
  <?php while (have_posts()) : the_post(); ?>
    <article <?php post_class(); ?>>
      <h1 class="ne-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
      <div><?php the_content(); ?></div>
    </article>
  <?php endwhile; ?>
  <?php the_posts_pagination(); ?>
<?php else : ?>
  <h1 class="ne-title"><?php esc_html_e('Wkrótce otwarcie', 'najeuszki-store'); ?></h1>
<?php endif; ?>
<?php get_footer(); ?>
