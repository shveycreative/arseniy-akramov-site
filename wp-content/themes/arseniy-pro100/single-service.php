<?php get_header(); ?>
<main class="section"><div class="container">
<?php if (have_posts()): while (have_posts()): the_post(); ?>
<article <?php post_class(); ?>><a href="<?php echo esc_url(get_post_type_archive_link('service')); ?>" class="muted">← Все услуги</a><h1 style="color:#0B1E3D;font-size:clamp(34px,5vw,58px)"><?php the_title(); ?></h1><div style="max-width:850px"><?php the_content(); ?></div><div style="margin-top:32px"><a class="button" href="<?php echo esc_url(home_url('/#contacts')); ?>">Обсудить задачу →</a></div></article>
<?php endwhile; endif; ?>
</div></main>
<?php get_footer(); ?>