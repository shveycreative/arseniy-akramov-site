<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();

$photo_id = absint(ap100_option('photo_id'));
$hero_bg = absint(get_theme_mod('ap100_hero_bg'));
$cta_bg = absint(get_theme_mod('ap100_cta_bg'));
?>
<section class="c-hero"<?php if ($hero_bg) : ?> style="--bg:url('<?php echo esc_url(wp_get_attachment_image_url($hero_bg, 'full')); ?>')"<?php endif; ?>>
    <div class="container c-hero__grid">
        <div>
            <h1>Арсений<br>Акрамов</h1>
            <p class="c-hero__role">Эксперт по недвижимости</p>
            <p>Барнаул · Горный Алтай · Краснодарский край</p>
            <a class="button button--primary" href="#contacts">Обсудить задачу →</a>
        </div>
        <?php if ($photo_id) : ?>
            <?php echo wp_get_attachment_image($photo_id, 'large', false, ['class' => 'c-hero__photo', 'loading' => 'eager']); ?>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container c-split">
        <div class="c-about">
            <h2>Опыт и экспертиза</h2>
            <p class="c-about__intro">Профессиональный подход, глубокое знание рынка и индивидуальные решения для каждого клиента.</p>
        </div>
        <div class="c-trust-panel">
            <span class="c-trust-panel__eyebrow">Личный подход</span>
            <h3>От первого обращения до завершения сделки</h3>
            <p>Помогаю разобраться в задаче, рассмотреть подходящие варианты и спланировать дальнейшие шаги. Все детали и условия обсуждаем заранее — с учётом вашей ситуации.</p>
            <a class="button button--primary" href="#contacts">Обсудить мою задачу <span aria-hidden="true">→</span></a>
        </div>
    </div>
</section>

<?php ap100_featured_section('new_build', 'Топ новостроек', 'Интересные предложения от застройщиков.'); ?>
<?php ap100_featured_section('secondary', 'Топ вторичной недвижимости', 'Подборка квартир и готовых объектов на вторичном рынке.'); ?>
<?php ap100_featured_section('country', 'Топ домов и земельных участков', 'Загородные дома, коттеджи и участки для жизни и инвестиций.'); ?>

<?php ap100_mortgage_teaser(); ?>

<section class="section section--white" id="reviews">
    <div class="container">
        <h2>Отзывы клиентов</h2>
        <p>Доверие клиентов — лучшая рекомендация.</p>
        <?php $reviews = new WP_Query(['post_type' => 'review', 'post_status' => 'publish', 'posts_per_page' => 9]); ?>
        <div class="c-row">
            <?php if ($reviews->have_posts()) : ?>
                <?php while ($reviews->have_posts()) : $reviews->the_post(); ?>
                    <?php ap100_review_card(get_the_ID()); ?>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="empty-state"><p>Здесь будут реальные отзывы клиентов.</p></div>
            <?php endif; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<?php if (wp_count_posts('service')->publish > 0) : ?>
<section class="section section--navy" id="services">
    <div class="container">
        <?php ap100_section_header('Услуги', 'Сопровождение на каждом этапе', 'От первого запроса до завершения сделки и переезда.'); ?>

        <?php
        $services_query = new WP_Query([
            'post_type' => 'service',
            'post_status' => 'publish',
            'posts_per_page' => 6,
            'orderby' => 'menu_order',
            'order' => 'ASC',
        ]);
        ?>

        <?php if ($services_query->have_posts()) : ?>
            <div class="service-grid">
                <?php while ($services_query->have_posts()) : $services_query->the_post(); ?>
                    <?php ap100_service_card(get_the_ID()); ?>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <div class="empty-state empty-state--dark">
                <h3>Услуги будут добавлены владельцем сайта</h3>
                <p>Направления: покупка, продажа, сопровождение сделки, ипотека, инвестиции и переезд.</p>
            </div>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
    </div>
</section>
<?php endif; ?>

<section class="c-cta" id="contacts"<?php if ($cta_bg) : ?> style="--bg:url('<?php echo esc_url(wp_get_attachment_image_url($cta_bg, 'full')); ?>')"<?php endif; ?>>
    <div class="container">
        <h2>Найдём решение для вашей недвижимости</h2>
        <p>Профессиональная консультация. Индивидуальный подход.</p>
        <?php echo do_shortcode('[ap100_form type="general"]'); ?>
    </div>
</section>

<?php get_footer(); ?>
