<?php
defined('ABSPATH') || exit;
$wordmark = get_field('wordmark', 'option');
$booking = get_field('header_booking_link', 'option');
$phone = get_field('phone', 'option');
$menu_items = wp_get_nav_menu_items(get_nav_menu_locations()['primary'] ?? 0) ?: [];
$menu_items = array_values(array_filter($menu_items, static fn($item): bool => mb_strtolower(trim(wp_strip_all_tags($item->title))) !== 'контакты'));
$navigation_href = static function ($item): string {
    $title = mb_strtolower(trim(wp_strip_all_tags($item->title)));
    if ($title === 'ресторан') {
        return is_front_page() ? '#about' : home_url('/#about');
    }
    if ($title === 'меню') {
        return is_front_page() ? '#cuisine' : home_url('/#cuisine');
    }
    return $item->url;
};
?>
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
  <a class="wordmark" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Кайфын — главная', 'kaifin'); ?>">
    <?php
    /* The source site uses this supplied transparent wordmark asset. */
    echo '<img class="wordmark__logo" src="' . esc_url(KAIFIN_URI . '/assets/images/brand/kaifyn-official-wordmark.png') . '" alt="Кайфын" loading="eager" fetchpriority="high">';
    ?>
  </a>
  <nav class="site-header__nav" aria-label="<?php esc_attr_e('Основная навигация', 'kaifin'); ?>">
    <?php foreach ($menu_items as $item) : $href = $navigation_href($item); ?><a href="<?php echo esc_url($href); ?>"<?php if (untrailingslashit($href) === untrailingslashit(home_url(add_query_arg([], $GLOBALS['wp']->request))) && !is_front_page()) : ?> aria-current="page"<?php endif; ?>><?php echo esc_html($item->title); ?></a><?php endforeach; ?>
  </nav>
  <div class="site-header__actions">
    <?php if (!empty($booking['title'])) : ?><button type="button" class="header-book restoplace-click-open"><?php echo esc_html($booking['title']); ?></button><?php endif; ?>
    <?php if ($phone) : ?><a class="header-phone" href="tel:<?php echo esc_attr(preg_replace('/\D+/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a><?php endif; ?>
  </div>
  <button class="mobile-menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="<?php esc_attr_e('Открыть меню', 'kaifin'); ?>"><span></span><span></span></button>
</header>
<div class="mobile-menu" id="mobile-menu" hidden><div class="mobile-menu__top"><span><?php esc_html_e('Навигация', 'kaifin'); ?></span><button type="button" class="mobile-menu__close" aria-label="<?php esc_attr_e('Закрыть меню', 'kaifin'); ?>">×</button></div><nav aria-label="<?php esc_attr_e('Мобильная навигация', 'kaifin'); ?>"><?php foreach ($menu_items as $index => $item) : ?><a href="<?php echo esc_url($navigation_href($item)); ?>"><span>0<?php echo esc_html((string) ($index + 1)); ?></span><?php echo esc_html($item->title); ?></a><?php endforeach; ?></nav></div>
<main>
