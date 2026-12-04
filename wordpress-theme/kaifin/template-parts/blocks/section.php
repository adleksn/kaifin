<?php
$title = get_field('section_title');
$description = get_field('section_description');
$link = get_field('section_link');
$is_banquet_hero = is_page('banquet') && $title === 'Праздничные мероприятия в ресторане Кайфын';
$is_loyalty_hero = is_page('loyalty') && $title === 'Программа лояльности';
$is_restaurant_hero = is_page('restaurant') && $title === 'Место для встреч и важных моментов';
$is_hookahs_hero = is_page('hookahs') && $title === 'Паровые коктейли';
$is_privacy_hero = is_page('privacy') && $title === 'Политика конфиденциальности';
$is_team_hero = is_page('team') && $title === 'Люди, которые создают атмосферу';
?>
<?php if ($is_banquet_hero) : ?>
<section class="inner-hero banquet-hero"><h1><?php echo esc_html($title); ?></h1><?php if ($description) : ?><p class="lede"><?php echo esc_html($description); ?></p><?php endif; ?><a class="action-link banquet-booking-cta" href="#banquet-request"><?php echo esc_html($link['title'] ?? 'Забронировать мероприятие'); ?></a></section>
<?php elseif ($is_loyalty_hero) : ?>
<section class="inner-hero loyalty-program-hero"><h1><?php echo esc_html($title); ?></h1><?php if ($description) : ?><p class="loyalty-hero__gift"><?php echo esc_html($description); ?></p><?php endif; ?><?php echo kaifin_link($link, 'action-link primary-button loyalty-register'); ?></section>
<?php elseif ($is_restaurant_hero) : ?>
<section class="inner-hero"><p class="eyebrow"><?php esc_html_e('О ресторане', 'kaifin'); ?></p><h1><?php echo esc_html($title); ?></h1><?php if ($description) : ?><p class="lede"><?php echo esc_html($description); ?></p><?php endif; ?></section>
<?php elseif ($is_hookahs_hero) : ?>
<section class="inner-hero"><p class="eyebrow"><?php esc_html_e('Вечерний ритуал', 'kaifin'); ?></p><h1><?php echo str_replace(' ', '<br>', esc_html($title)); ?></h1><?php if ($description) : ?><p class="lede"><?php echo esc_html($description); ?></p><?php endif; ?></section>
<?php elseif ($is_privacy_hero) : ?>
<section class="inner-hero"><p class="eyebrow"><?php esc_html_e('Документы', 'kaifin'); ?></p><h1><?php echo str_replace(' ', '<br>', esc_html($title)); ?></h1><?php if ($description) : ?><p class="lede"><?php echo esc_html($description); ?></p><?php endif; ?></section>
<?php elseif ($is_team_hero) : ?>
<section class="inner-hero team-hero"><p class="eyebrow"><?php esc_html_e('Люди Кайфына', 'kaifin'); ?></p><h1><?php echo esc_html($title); ?></h1><?php if ($description) : ?><p class="lede"><?php echo esc_html($description); ?></p><?php endif; ?></section>
<?php else : ?>
<section class="home-section kaifin-section"><div class="home-section__heading">
  <?php if ($title) : ?><h2><?php echo esc_html($title); ?></h2><?php endif; ?>
  <?php if ($description) : ?><p><?php echo esc_html($description); ?></p><?php endif; ?>
  <?php echo kaifin_link($link, 'text-link'); ?>
</div></section>
<?php endif; ?>
