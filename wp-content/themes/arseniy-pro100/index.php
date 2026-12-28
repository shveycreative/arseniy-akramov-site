<?php get_header(); ?>
<main class="section"><div class="container">
<?php if (have_posts()): while (have_posts()): the_post(); ?>
<article <?php post_class(); ?>><h1><?php the_title(); ?></h1><div><?php the_content(); ?></div></article>
<?php endwhile; the_posts_pagination(); else: ?>
<h1>Материалы скоро появятся</h1>
<?php endif; ?>
</div></main>
<?php get_footer(); ?>
