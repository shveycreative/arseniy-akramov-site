<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();

    $post_id = get_the_ID();
    $price = ap100_money(ap100_meta($post_id, '_ap_price'));
    $address = ap100_meta($post_id, '_ap_address');
    $rooms = ap100_meta($post_id, '_ap_rooms');
    $area = ap100_meta($post_id, '_ap_area');
    $floor = ap100_meta($post_id, '_ap_floor');
    $floors = ap100_meta($post_id, '_ap_floors');
    $features_raw = ap100_meta($post_id, '_ap_features');
    $video_url = ap100_meta($post_id, '_ap_video_url');
    $gallery_ids = ap100_gallery_ids($post_id);

    $terms = [];
    foreach (['city', 'region', 'property_type', 'property_market', 'property_condition'] as $taxonomy) {
        $assigned = get_the_terms($post_id, $taxonomy);
        $terms[$taxonomy] = ($assigned && !is_wp_error($assigned)) ? $assigned : [];
    }

    $location_parts = [];
    foreach (['city', 'region'] as $taxonomy) {
        if (!empty($terms[$taxonomy])) {
            $location_parts[] = $terms[$taxonomy][0]->name;
        }
    }
    $location = implode(', ', $location_parts);
    $features = preg_split('/\r\n|\r|\n/', (string) $features_raw);
    $features = array_values(array_filter(array_map('trim', $features)));

    $gallery_images = [];
    if (has_post_thumbnail($post_id)) {
        $gallery_images[] = get_post_thumbnail_id($post_id);
    }
    foreach ($gallery_ids as $attachment_id) {
        if (!in_array($attachment_id, $gallery_images, true) && wp_attachment_is_image($attachment_id)) {
            $gallery_images[] = $attachment_id;
        }
    }
    ?>
    <div class="page-head">
        <div class="container">
            <?php ap100_breadcrumbs(); ?>
            <p class="eyebrow">Объект недвижимости</p>
            <div class="property-head">
                <div>
                    <h1><?php the_title(); ?></h1>
                    <?php if ($address || $location) : ?>
                        <p class="property-head__address">
                            <?php echo esc_html($address ?: $location); ?>
                            <?php if ($address && $location && $address !== $location) : ?>
                                <span> · <?php echo esc_html($location); ?></span>
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                </div>
                <?php if ($price) : ?>
                    <p class="property-head__price"><?php echo esc_html($price); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="container property-single">
            <main class="property-single__main">
                <?php if ($gallery_images) : ?>
                    <div class="property-gallery">
                        <?php foreach ($gallery_images as $index => $attachment_id) : ?>
                            <div class="property-gallery__item <?php echo $index === 0 ? 'property-gallery__item--main' : 'property-gallery__item--thumb'; ?>">
                                <?php
                                echo wp_get_attachment_image(
                                    $attachment_id,
                                    $index === 0 ? 'large' : 'medium_large',
                                    false,
                                    [
                                        'loading' => $index === 0 ? 'eager' : 'lazy',
                                        'decoding' => 'async',
                                    ]
                                );
                                ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <div class="property-gallery">
                        <div class="property-gallery__item property-gallery__item--main">
                            <?php echo ap100_placeholder('Фотографии объекта скоро появятся'); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="property-specs">
                    <?php if ($rooms !== '') : ?>
                        <div><span>Комнат</span><strong><?php echo esc_html($rooms); ?></strong></div>
                    <?php endif; ?>
                    <?php if ($area !== '') : ?>
                        <div><span>Площадь</span><strong><?php echo esc_html($area); ?> м²</strong></div>
                    <?php endif; ?>
                    <?php if ($floor !== '') : ?>
                        <div><span>Этаж</span><strong><?php echo esc_html($floor); ?></strong></div>
                    <?php endif; ?>
                    <?php if ($floors !== '') : ?>
                        <div><span>Этажность</span><strong><?php echo esc_html($floors); ?></strong></div>
                    <?php endif; ?>
                    <?php foreach (['property_type' => 'Тип недвижимости', 'property_market' => 'Тип рынка', 'property_condition' => 'Состояние'] as $taxonomy => $label) : ?>
                        <?php if (!empty($terms[$taxonomy])) : ?>
                            <div><span><?php echo esc_html($label); ?></span><strong><?php echo esc_html($terms[$taxonomy][0]->name); ?></strong></div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <div class="prose property-description">
                    <?php the_content(); ?>
                </div>

                <?php if ($features) : ?>
                    <section class="property-features">
                        <h2>Особенности объекта</h2>
                        <ul>
                            <?php foreach ($features as $feature) : ?>
                                <li><?php echo esc_html($feature); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>

                <?php if ($video_url) : ?>
                    <section class="property-video">
                        <h2>Видеообзор объекта</h2>
                        <?php echo wp_kses(ap100_get_video_embed($video_url), [
                            'iframe' => [
                                'class' => true,
                                'src' => true,
                                'title' => true,
                                'loading' => true,
                                'allow' => true,
                                'allowfullscreen' => true,
                                'width' => true,
                                'height' => true,
                                'frameborder' => true,
                            ],
                            'a' => [
                                'class' => true,
                                'href' => true,
                                'target' => true,
                                'rel' => true,
                            ],
                        ]); ?>
                    </section>
                <?php endif; ?>
            </main>

            <aside class="property-single__aside">
                <div class="contact-card">
                    <p class="eyebrow">Понравился объект?</p>
                    <h2>Обсудим детали</h2>
                    <p>Расскажу об объекте, отвечу на вопросы и помогу организовать просмотр.</p>
                    <?php echo do_shortcode('[ap100_form type="property" id="' . absint($post_id) . '"]'); ?>
                </div>
            </aside>
        </div>
    </section>
    <?php
endwhile;

get_footer();
