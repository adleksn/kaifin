<?php
$images = get_field('gallery_images') ?: [];
$title = get_field('gallery_title') ?: 'Галерея';
$description = get_field('gallery_description');
$is_cuisine = is_front_page() && $title === 'Кухня';
$is_banquet_menu = is_page('banquet') && $title === 'Банкетное меню';
$is_loyalty_visual = is_page('loyalty') && $title === 'Уровни программы';
$home_menu_documents = [];
if ($is_cuisine) {
    $menu_page = get_page_by_path('menu');
    foreach (parse_blocks($menu_page?->post_content ?? '') as $block) {
        if (($block['blockName'] ?? '') === 'acf/kaifin-documents') {
            $home_menu_documents = array_values($block['attrs']['data']['documents'] ?? []);
            break;
        }
    }
}
?>
<?php if ($is_loyalty_visual && $images) : ?>
<section class="loyalty-program-visual" aria-label="<?php esc_attr_e('Уровни и бонусы программы лояльности', 'kaifin'); ?>">
  <?php echo kaifin_image((int) $images[0], 'full', '', 'Уровни программы лояльности: 5%, 7%, 10%; бонусы за регистрацию и оплату'); ?>
</section>
<?php elseif ($is_banquet_menu) : ?>
<section class="banquet-menu-viewer" aria-labelledby="banquet-menu-title">
  <div class="banquet-menu-viewer__heading"><h2 id="banquet-menu-title"><?php echo esc_html($title); ?></h2></div>
  <?php if ($images) : ?><div class="banquet-menu-pages" data-banquet-menu-gallery aria-label="<?php esc_attr_e('Банкетное меню: две страницы', 'kaifin'); ?>">
    <?php foreach ($images as $index => $image) : $full_url = wp_get_attachment_image_url((int) $image, 'full'); $alt = sprintf('Банкетное меню, страница %d', $index + 1); ?>
      <a href="<?php echo esc_url($full_url); ?>" data-banquet-menu-open data-image="<?php echo esc_url($full_url); ?>" data-alt="<?php echo esc_attr($alt); ?>" aria-label="<?php echo esc_attr(sprintf('Открыть банкетное меню, страница %d из %d', $index + 1, count($images))); ?>"><figure><?php echo kaifin_image($image, 'large', '', $alt); ?><span class="banquet-menu-pages__zoom" aria-hidden="true">+</span><figcaption><?php esc_html_e('Нажмите, чтобы увеличить', 'kaifin'); ?></figcaption></figure></a>
    <?php endforeach; ?>
  </div><dialog class="photo-lightbox" data-banquet-menu-dialog aria-label="Просмотр банкетного меню"><button class="photo-lightbox__close" type="button" data-banquet-menu-close aria-label="Закрыть"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg></button><img data-banquet-menu-image alt=""></dialog><?php endif; ?>
</section>
<?php else : ?>
<section<?php if ($is_cuisine) : ?> id="cuisine"<?php endif; ?> class="<?php echo esc_attr($is_cuisine ? 'home-cuisine home-section' : 'home-section kaifin-gallery'); ?>">
  <div class="home-section__heading"><h2><?php echo esc_html($title); ?></h2><?php if ($description) : ?><p><?php echo esc_html($description); ?></p><?php endif; ?></div>
  <div class="photo-carousel<?php echo $is_cuisine ? ' home-venue__gallery kitchen-showcase__carousel' : ''; ?>" aria-label="<?php echo esc_attr($title); ?>" data-photo-carousel>
  <?php if ($images) : ?>
    <div class="photo-carousel__viewport" data-photo-carousel-viewport tabindex="0"><div class="photo-carousel__track">
      <?php foreach ($images as $index => $image) :
        $full_url = wp_get_attachment_image_url((int) $image, 'full');
        $alt = (string) get_post_meta((int) $image, '_wp_attachment_image_alt', true);
        $alt = $alt ?: sprintf('%s, фото %d', $title, $index + 1);
      ?>
        <button class="photo-carousel__slide" type="button" data-photo-carousel-open data-image="<?php echo esc_url($full_url); ?>" data-alt="<?php echo esc_attr($alt); ?>" aria-label="<?php echo esc_attr(sprintf('%s: открыть фото %d', $title, $index + 1)); ?>"><?php echo kaifin_image($image, 'large', '', $alt); ?><span>Открыть фото</span></button>
      <?php endforeach; ?>
    </div></div>
    <?php if (count($images) > 1) : ?><div class="photo-carousel__controls" aria-label="<?php echo esc_attr('Навигация: ' . $title); ?>"><button type="button" data-photo-carousel-direction="-1" aria-label="Предыдущее фото">←</button><button type="button" data-photo-carousel-direction="1" aria-label="Следующее фото">→</button></div><?php endif; ?>
    <dialog class="photo-lightbox" data-photo-carousel-dialog aria-label="Просмотр фотографии"><button class="photo-lightbox__close" type="button" data-photo-carousel-close aria-label="Закрыть"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg></button><img data-photo-carousel-lightbox-image alt=""></dialog>
  </div>
  <?php if ($is_cuisine && $home_menu_documents) : ?><div class="home-cuisine__actions"><?php foreach ($home_menu_documents as $document) : $pages = array_values(array_filter((array) ($document['document_pages'] ?? []))); $label = (string) ($document['document_title'] ?? 'Открыть меню'); if (!$pages) { continue; } ?><div class="menu-viewer" data-menu-viewer><button type="button" class="menu-viewer__trigger" data-menu-viewer-open><?php echo esc_html($label); ?></button><div class="menu-viewer__source" data-menu-viewer-source aria-hidden="true"><?php foreach ($pages as $index => $page) : $url = wp_get_attachment_image_url((int) $page, 'full'); ?><a href="<?php echo esc_url($url); ?>" data-image="<?php echo esc_url($url); ?>" data-alt="<?php echo esc_attr(sprintf('%s, страница %d', $label, $index + 1)); ?>"></a><?php endforeach; ?></div><dialog class="menu-viewer-dialog" data-menu-viewer-dialog aria-label="<?php echo esc_attr($label); ?>"><div class="menu-viewer-dialog__bar"><button type="button" data-menu-viewer-zoom="-1" aria-label="Уменьшить масштаб">−</button><button type="button" data-menu-viewer-zoom="1" aria-label="Увеличить масштаб">+</button><span data-menu-viewer-index>1 / <?php echo esc_html((string) count($pages)); ?></span><button type="button" data-menu-viewer-close aria-label="Закрыть меню">×</button></div><button type="button" class="menu-viewer-dialog__arrow menu-viewer-dialog__arrow--prev" data-menu-viewer-prev aria-label="Предыдущая страница">←</button><img data-menu-viewer-image alt=""><button type="button" class="menu-viewer-dialog__arrow menu-viewer-dialog__arrow--next" data-menu-viewer-next aria-label="Следующая страница">→</button></dialog></div><?php endforeach; ?></div><?php endif; ?>
  <?php endif; ?>
</section>
<?php endif; ?>
