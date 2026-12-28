<?php get_header(); ?>
<main class="section"><div class="container">
  <div class="section-heading"><span class="eyebrow" style="color:#6B7280">Каталог</span><h1>Каталог недвижимости</h1><p>Выберите объект и свяжитесь со мной, чтобы узнать подробности.</p></div>
  <?php if (have_posts()): ?><div class="listing-grid">
    <?php while (have_posts()): the_post(); ?>
      <article class="listing-card"><a href="<?php the_permalink(); ?>"><div class="listing-image"><?php if (has_post_thumbnail()) { the_post_thumbnail('large'); } else { echo 'Фотография объекта'; } ?></div><div class="listing-body"><h2><?php the_title(); ?></h2><div class="listing-meta"><?php the_excerpt(); ?></div><div class="listing-price">Подробнее →</div></div></a></article>
    <?php endwhile; ?>
  </div><?php the_posts_pagination(); ?>
  <?php else: ?><p>Сейчас каталог наполняется. Свяжитесь со мной, и я помогу подобрать недвижимость под ваш запрос.</p><a class="button" href="<?php echo esc_url(home_url('/#contacts')); ?>">Обсудить задачу →</a><?php endif; ?>
</div></main>
<?php get_footer(); ?>