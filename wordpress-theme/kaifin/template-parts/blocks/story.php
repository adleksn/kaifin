<?php
$image = get_field('story_image');
$text = get_field('story_text');
$text = str_replace('nn', "\n\n", (string) $text);
$link = get_field('story_link');
$is_restaurant_story = is_page('restaurant') && get_field('story_title') === 'Кайфын — имя с историей';
?>
<?php if ($is_restaurant_story) : ?>
<section class="about-story"><div class="image-block"<?php if ($image) : ?> style="background-image:url('<?php echo esc_url(wp_get_attachment_image_url((int) $image, 'full')); ?>')"<?php endif; ?>></div><div><p class="eyebrow"><strong><?php esc_html_e('История названия', 'kaifin'); ?></strong></p><h2><?php echo esc_html(get_field('story_title')); ?></h2><?php echo wp_kses_post(wpautop($text)); ?><?php echo kaifin_link($link, 'about-story__menu-link'); ?></div></section>
<?php else : ?>
<section id="about" class="home-story home-section"><div class="home-story__media"><?php echo kaifin_image($image, 'large'); ?></div><div class="home-story__content"><div class="home-story__copy"><h2><?php echo esc_html(get_field('story_title')); ?></h2><?php echo wp_kses_post(wpautop($text)); ?></div></div></section>
<?php endif; ?>
