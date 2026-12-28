<?php get_header(); ?>
<main class="section"><div class="container">
<?php if (have_posts()): while (have_posts()): the_post(); ?>
<article <?php post_class(); ?>>
  <a href="<?php echo esc_url(get_post_type_archive_link('real_estate')); ?>" class="muted">← Все объекты</a>
  <h1 style="color:#0B1E3D;font-size:clamp(34px,5vw,58px);line-height:1.08"><?php the_title(); ?></h1>
  <?php if (has_post_thumbnail()): ?><div style="max-width:900px;margin:28px 0"><?php the_post_thumbnail('full'); ?></div><?php endif; ?>
  <div style="max-width:850px"><?php the_content(); ?></div>
  <div style="margin-top:32px"><a class="button" href="https://wa.me/79635756297" target="_blank" rel="noopener">Узнать об объекте в WhatsApp →</a> <a class="button button-outline" style="color:#0B1E3D;border-color:#0B1E3D" href="tel:+79635756297">Позвонить</a></div>
</article>
<?php endwhile; endif; ?>
</div></main>
<?php get_footer(); ?>