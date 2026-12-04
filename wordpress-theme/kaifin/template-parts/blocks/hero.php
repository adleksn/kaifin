<?php
$background = get_field('hero_background'); $heading = get_field('hero_heading'); $address = get_field('hero_address');
$primary = get_field('hero_primary_link'); $secondary = get_field('hero_secondary_link');
?>
<?php $background_url = $background ? wp_get_attachment_image_url($background, 'full') : KAIFIN_URI . '/assets/images/brand/home-banner.jpg'; ?>
<section class="home-hero" style="--hero:url('<?php echo esc_url($background_url); ?>')">
  <div class="hero-artwork" role="img" aria-label="<?php echo esc_attr($heading ?: 'Кайфын'); ?>" style="background-image:url('<?php echo esc_url($background_url); ?>')"></div>
  <div class="home-hero__content"><div class="hero-copy"><h1><?php echo esc_html($heading); ?></h1><p><?php echo esc_html($address); ?></p></div><div class="hero-actions"><button type="button" class="restaurant-booking-cta restoplace-click-open hero-actions__primary"><?php echo esc_html($primary['title'] ?? 'Бронь стола'); ?></button><?php echo kaifin_link($secondary); ?></div></div>
</section>
