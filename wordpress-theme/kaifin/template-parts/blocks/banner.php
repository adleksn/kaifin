<?php $background = get_field('banner_background'); $is_booking_banner = is_page('booking') && get_field('banner_title') === 'Ваш столик уже ждёт'; ?>
<?php if ($is_booking_banner) : ?>
<section class="booking-hero"<?php if ($background) : ?> style="background-image:url('<?php echo esc_url(wp_get_attachment_image_url((int) $background, 'full')); ?>')"<?php endif; ?>><p class="eyebrow"><?php echo esc_html(get_field('banner_eyebrow')); ?></p><h1><?php echo esc_html(get_field('banner_title')); ?></h1><?php if (get_field('banner_text')) : ?><p><?php echo esc_html(get_field('banner_text')); ?></p><?php endif; ?><button type="button" class="action-link restoplace-click-open"><?php echo esc_html((get_field('banner_primary_link')['title'] ?? 'Бронь стола')); ?></button></section>
<?php elseif (is_page('restaurant') && get_field('banner_title') === 'Детская комната') : ?>
<section class="kids-section" id="kids"><?php echo kaifin_image($background, 'large', 'kids-section__image', 'Детская игровая комната ресторана Кайфын'); ?><div class="kids-section__content"><p class="eyebrow"><?php echo esc_html(get_field('banner_eyebrow')); ?></p><h2><?php echo esc_html(get_field('banner_title')); ?></h2><?php if (get_field('banner_text')) : ?><p><?php echo esc_html(get_field('banner_text')); ?></p><?php endif; ?><button type="button" class="kids-section__booking restoplace-click-open"><?php echo esc_html((get_field('banner_primary_link')['title'] ?? 'Бронь стола')); ?></button></div></section>
<?php else : ?>
<section class="kaifin-banner"<?php if ($background) : ?> style="background-image:linear-gradient(90deg, rgba(19,3,0,.74), rgba(19,3,0,.3)),url('<?php echo esc_url(wp_get_attachment_image_url($background, 'full')); ?>')"<?php endif; ?>>
  <div class="kaifin-banner__content">
    <?php if (get_field('banner_eyebrow')) : ?><p class="kaifin-banner__eyebrow"><?php echo esc_html(get_field('banner_eyebrow')); ?></p><?php endif; ?>
    <h1><?php echo esc_html(get_field('banner_title')); ?></h1>
    <?php if (get_field('banner_text')) : ?><p class="kaifin-banner__text"><?php echo esc_html(get_field('banner_text')); ?></p><?php endif; ?>
    <div class="kaifin-banner__actions"><?php echo kaifin_link(get_field('banner_primary_link'), 'primary-button'); ?><?php echo kaifin_link(get_field('banner_secondary_link'), 'text-link'); ?></div>
  </div>
</section>
<?php endif; ?>
