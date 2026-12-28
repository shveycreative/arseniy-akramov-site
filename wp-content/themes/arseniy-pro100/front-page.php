<?php get_header(); ?>
<main>
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-content">
      <span class="eyebrow">Персональное сопровождение сделок</span>
      <h1>Арсений <span>Акрамов</span></h1>
      <p class="hero-subtitle">Эксперт по недвижимости</p>
      <p class="hero-copy">Помогаю подобрать, продать и приобрести недвижимость. Лично участвую в процессе, внимательно отношусь к деталям и сопровождаю клиента на всех этапах сделки.</p>
      <div class="hero-actions">
        <a class="button" href="#contacts">Обсудить задачу <span aria-hidden="true">&nbsp;→</span></a>
        <a class="button button-outline" href="<?php echo esc_url(get_post_type_archive_link('real_estate')); ?>">Смотреть объекты</a>
      </div>
    </div>
    <div class="hero-photo">
      <?php
      $hero_image = get_theme_mod('arseniy_hero_image');
      if ($hero_image) {
          echo '<img src="' . esc_url($hero_image) . '" alt="Арсений Акрамов — эксперт по недвижимости">';
      } else {
          echo '<div class="photo-placeholder"><div><strong>Фотография Арсения</strong><span>Загрузить исходное фото через настройки темы или медиатеку WordPress</span></div></div>';
      }
      ?>
    </div>
  </div>
</section>

<section class="section section-cream" id="about">
  <div class="container about-grid">
    <div class="about-copy">
      <span class="eyebrow" style="color:#6B7280">Личный подход</span>
      <h2>Опыт и экспертиза</h2>
      <p>Я внимательно изучаю особенности каждого объекта и обстоятельства сделки. Для меня важно, чтобы клиент понимал условия, видел реальную картину и мог принять взвешенное решение. Лично участвую в процессе, помогаю разобраться в деталях и сопровождаю на всех необходимых этапах. При необходимости привлекаю юриста для дополнительной экспертизы.</p>
      <div class="feature-list">
        <div class="feature">Личное участие</div>
        <div class="feature">Профессиональный подход</div>
        <div class="feature">Прозрачность взаимодействия</div>
        <div class="feature">Внимание к деталям</div>
      </div>
    </div>
    <div class="about-panel">
      <strong>Недвижимость — это важное решение. Я помогу пройти этот путь спокойно и осознанно.</strong>
      <p>Без шаблонных обещаний и лишних посредников. С вниманием к вашей задаче и обстоятельствам.</p>
    </div>
  </div>
</section>

<section class="section" id="objects">
  <div class="container">
    <div class="section-heading">
      <span class="eyebrow" style="color:#6B7280">Подборка предложений</span>
      <h2>Объекты недвижимости</h2>
      <p>Актуальные предложения и объекты, которые заслуживают внимания.</p>
    </div>
    <div class="listing-grid">
      <?php
      $objects = new WP_Query(array('post_type'=>'real_estate','posts_per_page'=>3,'post_status'=>'publish'));
      if ($objects->have_posts()):
        while ($objects->have_posts()): $objects->the_post(); ?>
          <article class="listing-card">
            <a href="<?php the_permalink(); ?>">
              <div class="listing-image"><?php if (has_post_thumbnail()) { the_post_thumbnail('large'); } else { echo 'Фотография объекта'; } ?></div>
              <div class="listing-body"><h3><?php the_title(); ?></h3><div class="listing-meta"><?php echo esc_html(get_the_excerpt()); ?></div><div class="listing-price">Подробнее об объекте →</div></div>
            </a>
          </article>
        <?php endwhile; wp_reset_postdata();
      else: ?>
        <article class="listing-card"><div class="listing-image">Фотография объекта</div><div class="listing-body"><h3>Первый объект скоро появится</h3><div class="listing-meta">Каталог будет наполняться актуальными предложениями.</div></div></article>
      <?php endif; ?>
    </div>
    <div class="section-action"><a class="button" href="<?php echo esc_url(get_post_type_archive_link('real_estate')); ?>">Все объекты →</a></div>
  </div>
</section>

<section class="section section-cream" id="reviews">
  <div class="container reviews-grid">
    <div class="section-heading">
      <span class="eyebrow" style="color:#6B7280">Опыт клиентов</span>
      <h2>Отзывы клиентов</h2>
      <p>Доверие клиентов — лучшая рекомендация.</p>
    </div>
    <div>
      <?php
      $reviews = new WP_Query(array('post_type'=>'testimonial','posts_per_page'=>1,'post_status'=>'publish'));
      if ($reviews->have_posts()):
        while ($reviews->have_posts()): $reviews->the_post(); ?>
          <div class="review-placeholder"><p>“<?php the_content(); ?>”</p><small><?php the_title(); ?></small></div>
        <?php endwhile; wp_reset_postdata();
      else: ?>
        <div class="review-placeholder"><p>Для меня важны честная работа, понятные условия и результат, который действительно отвечает задаче клиента.</p><small>Принцип работы</small></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="contact-section" id="contacts">
  <div class="container contact-grid">
    <div class="contact-copy">
      <span class="eyebrow">Свяжитесь со мной</span>
      <h2>Найдём решение для вашей недвижимости</h2>
      <p>Расскажите, что вы планируете. Я свяжусь с вами и помогу определить дальнейшие шаги.</p>
      <div class="contact-links">
        <a href="tel:+79635756297">Позвонить</a>
        <a href="https://wa.me/79635756297" target="_blank" rel="noopener">WhatsApp</a>
        <a href="https://t.me/NedvijkaPRO100" target="_blank" rel="noopener">Telegram</a>
        <a href="https://web.max.ru/-78157310684521" target="_blank" rel="noopener">MAX</a>
      </div>
    </div>
    <form class="contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
      <input type="hidden" name="action" value="arseniy_contact">
      <?php wp_nonce_field('arseniy_contact', 'arseniy_nonce'); ?>
      <div class="form-row"><label for="contact-name">Ваше имя</label><input id="contact-name" name="name" type="text" autocomplete="name" required></div>
      <div class="form-row"><label for="contact-phone">Телефон</label><input id="contact-phone" name="phone" type="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" required></div>
      <div class="form-row"><label for="contact-message">Кратко опишите задачу (необязательно)</label><textarea id="contact-message" name="message"></textarea></div>
      <button class="button" type="submit">Отправить запрос →</button>
      <div class="form-row"><label><input type="checkbox" name="consent" value="1" required> Я согласен(на) на обработку персональных данных. <a href="<?php echo esc_url(get_privacy_policy_url()); ?>" target="_blank" rel="noopener">Политика конфиденциальности</a></label></div><p class="form-note">Отправляя заявку, вы подтверждаете согласие на обработку указанных данных.</p>
      <?php if (isset($_GET['contact']) && $_GET['contact']==='sent'): ?><p role="status">Спасибо! Заявка отправлена.</p><?php elseif (isset($_GET['contact']) && $_GET['contact']!=='sent'): ?><p role="alert">Не удалось отправить заявку. Попробуйте связаться со мной по телефону.</p><?php endif; ?>
    </form>
  </div>
</section>
</main>
<?php get_footer(); ?>
