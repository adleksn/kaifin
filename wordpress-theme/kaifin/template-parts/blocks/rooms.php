<?php
defined('ABSPATH') || exit;
$rooms = array_values(get_field('rooms') ?: []);
$first_room = $rooms[0] ?? [];
$bar_room = $rooms[1] ?? [];
$banquet_room = $rooms[2] ?? [];
$gallery_images = array_values(array_filter(array_map('intval', get_field('rooms_gallery') ?: [])));
if (!$gallery_images) {
    $gallery_images = array_values(array_filter(array_map(static fn(array $room): int => (int) ($room['room_image'] ?? 0), $rooms)));
}
?>
<section class="home-venue home-section">
  <div class="home-section__heading"><h2><?php echo esc_html(get_field('rooms_title')); ?></h2><p><?php echo esc_html(get_field('rooms_description')); ?></p><?php if (get_field('rooms_note')) : ?><p class="home-venue__note"><?php echo esc_html(get_field('rooms_note')); ?></p><?php endif; ?></div>
  <?php if ($first_room || $bar_room) : ?><div class="home-venue__rooms"><?php if ($first_room) : ?><section class="home-venue__floor">
    <?php if (!empty($first_room['room_floor'])) : ?><p class="home-venue__floor-label"><?php echo esc_html($first_room['room_floor']); ?></p><?php endif; ?>
    <div class="home-venue__room"><h3><?php echo esc_html($first_room['room_title'] ?? ''); ?></h3><p><?php echo esc_html($first_room['room_text'] ?? ''); ?></p></div>
  </section><?php endif; ?><?php if ($bar_room) : ?><section class="home-venue__floor home-venue__floor--bar"><h3><?php echo esc_html($bar_room['room_title'] ?? ''); ?></h3><p><?php echo esc_html($bar_room['room_text'] ?? ''); ?></p></section><?php endif; ?></div><?php endif; ?>
  <?php if ($gallery_images) : ?><section class="photo-carousel home-venue__gallery" aria-label="Пространство ресторана" data-photo-carousel>
    <div class="photo-carousel__viewport" data-photo-carousel-viewport tabindex="0"><div class="photo-carousel__track"><?php foreach ($gallery_images as $index => $image_id) : $full_url = wp_get_attachment_image_url($image_id, 'full'); $alt = (string) get_post_meta($image_id, '_wp_attachment_image_alt', true); $alt = $alt ?: sprintf('Пространство ресторана, фото %d', $index + 1); ?><button class="photo-carousel__slide" type="button" data-photo-carousel-open data-image="<?php echo esc_url($full_url); ?>" aria-label="<?php echo esc_attr(sprintf('Пространство ресторана: открыть фото %d', $index + 1)); ?>"><?php echo kaifin_image($image_id, 'large', '', $alt); ?><span>Открыть фото</span></button><?php endforeach; ?></div></div>
    <?php if (count($gallery_images) > 1) : ?><div class="photo-carousel__controls" aria-label="Навигация: Пространство ресторана"><button type="button" data-photo-carousel-direction="-1" aria-label="Предыдущее фото">←</button><button type="button" data-photo-carousel-direction="1" aria-label="Следующее фото">→</button></div><?php endif; ?>
    <dialog class="photo-lightbox" data-photo-carousel-dialog aria-label="Просмотр фотографии"><button class="photo-lightbox__close" type="button" data-photo-carousel-close aria-label="Закрыть"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg></button><img data-photo-carousel-lightbox-image alt=""></dialog>
  </section><?php endif; ?>
  <?php if ($banquet_room) : ?><section class="home-venue__after-gallery home-venue__after-gallery--floor"><?php if (!empty($banquet_room['room_floor'])) : ?><p class="home-venue__floor-label"><?php echo esc_html($banquet_room['room_floor']); ?></p><?php endif; ?><h3><?php echo esc_html($banquet_room['room_title'] ?? ''); ?></h3><p><?php echo esc_html($banquet_room['room_text'] ?? ''); ?></p></section><?php endif; ?>
</section>
