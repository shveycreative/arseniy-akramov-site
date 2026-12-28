<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Арсений Акрамов — главная">
      <span class="brand-mark" aria-hidden="true"></span>
      <span>АРСЕНИЙ АКРАМОВ<small>НЕДВИЖИМОСТЬ PRO100</small></span>
    </a>
    <button class="menu-toggle" type="button" aria-label="Открыть меню" aria-expanded="false">☰</button>
    <nav class="main-nav" aria-label="Главное меню">
      <a href="<?php echo esc_url(home_url('/')); ?>">Главная</a>
      <a href="<?php echo esc_url(get_post_type_archive_link('real_estate')); ?>">Объекты</a>
      <a href="<?php echo esc_url(get_post_type_archive_link('service')); ?>">Услуги</a>
      <a href="<?php echo esc_url(home_url('/#reviews')); ?>">Отзывы</a>
      <a href="<?php echo esc_url(home_url('/#contacts')); ?>">Контакты</a>
    </nav>
    <a class="header-phone" href="tel:+79635756297">+7 963 575-62-97</a>
  </div>
</header>
