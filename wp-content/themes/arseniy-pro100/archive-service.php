<?php get_header(); ?>
<main class="section"><div class="container">
  <div class="section-heading"><span class="eyebrow" style="color:#6B7280">Чем могу помочь</span><h1>Услуги</h1><p>Личное участие и сопровождение с учётом вашей задачи.</p></div>
  <?php if (have_posts()): ?><div class="listing-grid"><?php while (have_posts()): the_post(); ?><article class="listing-card"><a href="<?php the_permalink(); ?>"><div class="listing-body"><h2><?php the_title(); ?></h2><div class="listing-meta"><?php the_excerpt(); ?></div><div class="listing-price">Подробнее →</div></div></a></article><?php endwhile; ?></div><?php else: ?><p>Информация об услугах скоро появится. Вы можете связаться со мной напрямую.</p><a class="button" href="<?php echo esc_url(home_url('/#contacts')); ?>">Связаться →</a><?php endif; ?>
</div></main>
<?php get_footer(); ?>