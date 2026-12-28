<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

$photo_id = absint(ap100_option('photo_id'));
$hero_title = ap100_option('hero_title', 'Недвижимость с Арсением PRO100');
$hero_text = ap100_option('hero_text', 'Персональный подход к выбору, продаже и сопровождению недвижимости.');
$hero_primary = ap100_option('hero_button_primary', 'Обсудить задачу');
$hero_secondary = ap100_option('hero_button_secondary', 'Смотреть объекты');
$about_text = ap100_option('about_text', 'Я лично сопровождаю клиента на всех этапах: изучаю задачу, документы и особенности объекта, помогаю разобраться в деталях и принимать взвешенные решения. Стоимость и условия обсуждаю прозрачно, а при необходимости привлекаю юриста для дополнительной экспертизы.');
?>

<section class="hero">
    <div class="container hero__grid">
        <div class="hero__content">
            <p class="eyebrow">Персональный сайт специалиста по недвижимости</p>
            <h1><?php echo esc_html($hero_title); ?></h1>
            <p class="hero__lead"><?php echo esc_html($hero_text); ?></p>
            <div class="hero__actions">
                <a class="button button--primary" href="<?php echo esc_url(ap100_contact_url()); ?>"><?php echo esc_html($hero_primary); ?></a>
                <a class="button button--ghost" href="<?php echo esc_url(get_post_type_archive_link('property')); ?>"><?php echo esc_html($hero_secondary); ?></a>
            </div>
            <ul class="hero__facts">
                <li>Личное сопровождение</li>
                <li>Прозрачные условия</li>
                <li>Внимание к документам</li>
            </ul>
        </div>
        <div class="hero__media">
            <?php if ($photo_id) : ?>
                <?php echo wp_get_attachment_image($photo_id, 'ap100-hero', false, ['class' => 'hero__photo', 'loading' => 'eager', 'decoding' => 'async']); ?>
            <?php else : ?>
                <?php echo ap100_placeholder('Фото Арсения'); ?>
            <?php endif; ?>
            <div class="hero__caption">
                <span>Арсений Акрамов</span>
                <small>Специалист по недвижимости</small>
            </div>
        </div>
    </div>
</section>

<section class="section section--white" id="about">
    <div class="container about__grid">
        <div>
            <p class="eyebrow">Обо мне</p>
            <h2>Личный подход.<br>Профессиональный результат.</h2>
        </div>
        <div class="prose">
            <?php echo wpautop(wp_kses_post($about_text)); ?>
        </div>
    </div>
</section>

<section class="section" id="featured">
    <div class="container">
        <?php ap100_section_header('Избранные объекты', 'Недвижимость, которую стоит рассмотреть', 'Подборка обновляется через административную панель.'); ?>

        <?php
        $featured_query = new WP_Query([
            'post_type' => 'property',
            'post_status' => 'publish',
            'posts_per_page' => 3,
            'meta_key' => '_ap_featured',
            'meta_value' => '1',
            'orderby' => 'date',
            'order' => 'DESC',
        ]);

        if (!$featured_query->have_posts()) {
            $featured_query = new WP_Query([
                'post_type' => 'property',
                'post_status' => 'publish',
                'posts_per_page' => 3,
                'orderby' => 'date',
                'order' => 'DESC',
            ]);
        }
        ?>

        <?php if ($featured_query->have_posts()) : ?>
            <div class="property-grid">
                <?php while ($featured_query->have_posts()) : $featured_query->the_post(); ?>
                    <?php ap100_property_card(get_the_ID()); ?>
                <?php endwhile; ?>
            </div>
            <div class="section-action">
                <a class="button button--ghost" href="<?php echo esc_url(get_post_type_archive_link('property')); ?>">Все объекты</a>
            </div>
        <?php else : ?>
            <?php ap100_empty_state('Объекты скоро появятся', 'Пока здесь нет опубликованных предложений. Свяжитесь со мной, чтобы обсудить вашу задачу.', ap100_contact_url(), 'Обсудить задачу'); ?>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
    </div>
</section>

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

<section class="section section--white" id="why-me">
    <div class="container why-me">
        <div>
            <p class="eyebrow">Почему со мной работают</p>
            <h2>Без пустых обещаний.<br>С вниманием к деталям.</h2>
        </div>
        <div class="why-me__text">
            <p>Я лично изучаю документы и особенности каждого объекта. При необходимости привлекаю юриста для дополнительной экспертизы. Сопровождаю вас на всех этапах сделки, помогаю разобраться в деталях и принять взвешенное решение.</p>
            <ul class="check-list">
                <li>Личное участие в каждом проекте</li>
                <li>Прозрачное обсуждение условий</li>
                <li>Внимательная работа с документами</li>
                <li>Сопровождение после принятия решения</li>
            </ul>
        </div>
    </div>
</section>

<section class="section" id="reviews">
    <div class="container">
        <?php ap100_section_header('Отзывы', 'Что говорят клиенты'); ?>

        <?php
        $reviews_query = new WP_Query([
            'post_type' => 'review',
            'post_status' => 'publish',
            'posts_per_page' => 3,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);
        ?>

        <?php if ($reviews_query->have_posts()) : ?>
            <div class="review-grid">
                <?php while ($reviews_query->have_posts()) : $reviews_query->the_post(); ?>
                    <?php ap100_review_card(get_the_ID()); ?>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <div class="empty-state">
                <h3>Отзывы появятся здесь</h3>
                <p>Здесь будут опубликованы только реальные отзывы клиентов.</p>
            </div>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
    </div>
</section>

<section class="section section--cream" id="contacts">
    <div class="container cta-grid">
        <div class="cta-grid__content">
            <p class="eyebrow">Следующий шаг</p>
            <h2>Обсудим вашу задачу</h2>
            <p>Расскажите, что вы планируете: покупку, продажу или сопровождение сделки. Я свяжусь с вами и помогу определить следующий шаг.</p>
            <div class="cta-contacts">
                <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', ap100_option('phone', '+7 963 575-62-97'))); ?>"><?php echo esc_html(ap100_option('phone', '+7 963 575-62-97')); ?></a>
                <a href="<?php echo esc_url(ap100_option('telegram', 'https://t.me/NedvijkaPRO100')); ?>" target="_blank" rel="noopener noreferrer">Telegram</a>
                <a href="<?php echo esc_url(ap100_option('max_personal', 'https://web.max.ru/-78157310684521')); ?>" target="_blank" rel="noopener noreferrer">MAX</a>
            </div>
        </div>
        <div class="cta-grid__form">
            <?php echo do_shortcode('[ap100_form type="general"]'); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>