<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Управление объектами, которые выводятся в тематических подборках PRO100.
 * Не затрагивает существующую интеграцию ВКонтакте и текущие поля объектов.
 */
add_action('add_meta_boxes', function () {
    add_meta_box(
        'ap100_top_selection',
        'Подборка «Топ объектов»',
        'ap100_top_selection_box',
        'property',
        'side',
        'high'
    );
});

function ap100_top_selection_box($post)
{
    wp_nonce_field('ap100_top_selection_save', 'ap100_top_nonce');
    $enabled = get_post_meta($post->ID, '_ap_top_enabled', true);
    $category = get_post_meta($post->ID, '_ap_top_category', true);
    ?>
    <p>
        <label>
            <input type="checkbox" name="ap100_top_enabled" value="1" <?php checked($enabled, '1'); ?>>
            <strong>Показывать объект в топе</strong>
        </label>
    </p>
    <p>
        <label for="ap100_top_category"><strong>Раздел топа</strong></label>
        <select name="ap100_top_category" id="ap100_top_category" class="widefat">
            <option value="">— Выберите раздел —</option>
            <option value="new_build" <?php selected($category, 'new_build'); ?>>Топ новостроек</option>
            <option value="secondary" <?php selected($category, 'secondary'); ?>>Топ вторичной недвижимости</option>
            <option value="country" <?php selected($category, 'country'); ?>>Топ домов и участков</option>
        </select>
    </p>
    <p class="description">Отмеченный и опубликованный объект появится в выбранной подборке на главной странице и на общей странице топа.</p>
    <?php
}

add_action('save_post_property', function ($post_id) {
    if (
        !isset($_POST['ap100_top_nonce'])
        || !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['ap100_top_nonce'])),
            'ap100_top_selection_save'
        )
    ) {
        return;
    }

    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id)) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $enabled = !empty($_POST['ap100_top_enabled']) ? '1' : '0';
    $category = isset($_POST['ap100_top_category']) && !is_array($_POST['ap100_top_category'])
        ? sanitize_key(wp_unslash($_POST['ap100_top_category']))
        : '';

    $allowed_categories = ['new_build', 'secondary', 'country'];
    if (!in_array($category, $allowed_categories, true)) {
        $category = '';
    }

    update_post_meta($post_id, '_ap_top_enabled', $enabled);
    update_post_meta($post_id, '_ap_top_category', $category);
});

add_filter('manage_property_posts_columns', function ($columns) {
    $columns['ap100_top'] = 'В топе';
    return $columns;
});

add_action('manage_property_posts_custom_column', function ($column, $post_id) {
    if ($column === 'ap100_top') {
        $enabled = get_post_meta($post_id, '_ap_top_enabled', true) === '1';
        $category = get_post_meta($post_id, '_ap_top_category', true);
        $labels = [
            'new_build' => 'Новостройки',
            'secondary' => 'Вторичка',
            'country' => 'Дома / участки',
        ];
        echo $enabled ? esc_html($labels[$category] ?? 'Да, раздел не выбран') : '—';
    }
}, 10, 2);

function ap100_featured_query($category = '', $limit = 4)
{
    $meta_query = [
        [
            'key' => '_ap_top_enabled',
            'value' => '1',
            'compare' => '=',
        ],
    ];

    if ($category !== '') {
        $meta_query[] = [
            'key' => '_ap_top_category',
            'value' => $category,
            'compare' => '=',
        ];
    }

    return new WP_Query([
        'post_type' => 'property',
        'post_status' => 'publish',
        'posts_per_page' => absint($limit),
        'meta_query' => $meta_query,
        'orderby' => 'date',
        'order' => 'DESC',
        'no_found_rows' => true,
    ]);
}

function ap100_featured_section($category, $title, $description = '', $limit = 4)
{
    $query = ap100_featured_query($category, $limit);
    ?>
    <section class="section featured-section">
        <div class="container">
            <header class="section-header">
                <p class="eyebrow">PRO100 · избранные предложения</p>
                <h2><?php echo esc_html($title); ?></h2>
                <?php if ($description) : ?>
                    <p class="section-header__text"><?php echo esc_html($description); ?></p>
                <?php endif; ?>
            </header>

            <?php if ($query->have_posts()) : ?>
                <div class="featured-grid">
                    <?php while ($query->have_posts()) : $query->the_post(); ?>
                        <?php ap100_property_card(get_the_ID()); ?>
                    <?php endwhile; ?>
                </div>
            <?php else : ?>
                <?php ap100_empty_state('Подборка обновляется', 'Свяжитесь со мной — помогу подобрать подходящий вариант.', ap100_contact_url(), 'Обсудить задачу'); ?>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>

            <?php if (!is_page('top-obektov')) : ?>
                <p class="featured-section__more">
                    <a class="button button--ghost" href="<?php echo esc_url(home_url('/top-obektov/')); ?>">Все топовые предложения →</a>
                </p>
            <?php endif; ?>
        </div>
    </section>
    <?php
}

/**
 * Создаёт отдельную страницу подборки один раз, если её ещё нет.
 */
add_action('init', function () {
    if (get_option('ap100_top_page_seeded_v1')) {
        return;
    }

    $existing = get_page_by_path('top-obektov', OBJECT, 'page');
    if (!$existing) {
        $page_id = wp_insert_post([
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => 'Топ объектов недвижимости',
            'post_name' => 'top-obektov',
            'post_content' => '',
        ]);

        if (is_wp_error($page_id)) {
            return;
        }
    }

    update_option('ap100_top_page_seeded_v1', 1, false);
}, 35);
