<?php
$items = get_field('contact_items') ?: [];
$map_url = get_field('contacts_map_url');
?>
<?php if (is_page('contacts')) : ?>
<section class="inner-hero"><p class="eyebrow"><?php esc_html_e('Контакты', 'kaifin'); ?></p><h1><?php esc_html_e('Ждём вас', 'kaifin'); ?><br><?php esc_html_e('в Кайфыне', 'kaifin'); ?></h1></section>
<?php if ($items) : ?><section class="contact-grid"><?php foreach ($items as $item) : ?><div><span><?php echo esc_html($item['contact_label'] ?? ''); ?></span><?php if (!empty($item['contact_link']['url'])) : ?><?php echo kaifin_link($item['contact_link'], ''); ?><?php else : ?><p><?php echo nl2br(esc_html($item['contact_value'] ?? '')); ?></p><?php endif; ?></div><?php endforeach; ?></section><?php endif; ?>
<?php if ($map_url) : ?><section class="map-embed"><iframe title="<?php echo esc_attr(get_field('contacts_map_title') ?: 'Кайфын на карте'); ?>" src="<?php echo esc_url($map_url); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></section><?php endif; ?>
<section class="contacts-map"><p class="eyebrow"><?php echo esc_html(get_field('contacts_route_title')); ?></p><h2><?php esc_html_e('Мы в микрорайоне Ольгино', 'kaifin'); ?></h2><?php if (get_field('contacts_route_text')) : ?><p><?php echo esc_html(get_field('contacts_route_text')); ?></p><?php endif; ?><?php echo kaifin_link(get_field('contacts_route_link'), 'action-link'); ?></section>
<?php else : ?>
<section class="home-section kaifin-contacts">
  <div class="home-section__heading"><h2><?php echo esc_html(get_field('contacts_title')); ?></h2><?php if (get_field('contacts_text')) : ?><p><?php echo esc_html(get_field('contacts_text')); ?></p><?php endif; ?></div>
  <?php if ($items) : ?><div class="kaifin-contacts__grid">
    <?php foreach ($items as $item) : ?><article class="kaifin-contacts__item"><span><?php echo esc_html($item['contact_label'] ?? ''); ?></span><?php if (!empty($item['contact_link'])) : ?><?php echo kaifin_link($item['contact_link'], 'text-link'); ?><?php else : ?><p><?php echo nl2br(esc_html($item['contact_value'] ?? '')); ?></p><?php endif; ?></article><?php endforeach; ?>
  </div><?php endif; ?>
  <?php if ($map_url) : ?><div class="kaifin-contacts__map"><iframe title="<?php echo esc_attr(get_field('contacts_map_title') ?: 'Карта'); ?>" src="<?php echo esc_url($map_url); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div><?php endif; ?>
  <div class="kaifin-contacts__route"><h3><?php echo esc_html(get_field('contacts_route_title')); ?></h3><?php if (get_field('contacts_route_text')) : ?><p><?php echo esc_html(get_field('contacts_route_text')); ?></p><?php endif; ?><?php echo kaifin_link(get_field('contacts_route_link'), 'primary-button'); ?></div>
</section>
<?php endif; ?>
