<?php
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<div class="page-head">
    <div class="container">
        <?php ap100_breadcrumbs(); ?>
        <p class="eyebrow">PRO100 · избранные предложения</p>
        <h1>Топ объектов недвижимости</h1>
        <p class="page-head__lead">Подборка предложений, которые я выделил для удобного и быстрого поиска.</p>
    </div>
</div>

<?php ap100_featured_section('new_build', 'Топ новостроек', 'Интересные предложения от застройщиков.', 100); ?>
<?php ap100_featured_section('secondary', 'Топ вторичной недвижимости', 'Квартиры и другие готовые объекты на вторичном рынке.', 100); ?>
<?php ap100_featured_section('country', 'Топ домов и земельных участков', 'Загородные дома, коттеджи и участки.', 100); ?>

<?php get_footer(); ?>
