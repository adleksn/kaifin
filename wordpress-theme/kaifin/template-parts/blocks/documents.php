<?php
$documents = get_field('documents') ?: [];
$is_menu_page = is_page('menu');
?>
<?php if ($is_menu_page) : ?>
<section class="inner-hero menu-documents-hero"><p class="eyebrow">Кухня и бар</p><h1>Меню</h1><p class="lede">Откройте нужное меню и листайте его прямо на сайте.</p></section>
<section class="menu-list menu-list--documents" aria-label="<?php esc_attr_e('Меню ресторана', 'kaifin'); ?>">
  <?php foreach ($documents as $document) :
    $pages = array_values(array_filter((array) ($document['document_pages'] ?? [])));
    $label = (string) ($document['document_button_label'] ?? 'Открыть меню');
  ?>
    <article class="menu-document" data-menu-viewer>
      <?php if ($document['document_number'] ?? '') : ?><span><?php echo esc_html($document['document_number']); ?></span><?php endif; ?>
      <b><?php echo esc_html($document['document_title'] ?? ''); ?></b>
      <?php if ($pages) : ?><button type="button" class="menu-viewer__trigger" data-menu-viewer-open><?php echo esc_html($label); ?></button>
        <div class="menu-viewer__source" data-menu-viewer-source aria-hidden="true"><?php foreach ($pages as $index => $page) : $url = wp_get_attachment_image_url((int) $page, 'full'); ?><a href="<?php echo esc_url($url); ?>" data-image="<?php echo esc_url($url); ?>" data-alt="<?php echo esc_attr(sprintf('%s, страница %d', $document['document_title'] ?? 'Меню', $index + 1)); ?>"></a><?php endforeach; ?></div>
        <dialog class="menu-viewer-dialog" data-menu-viewer-dialog aria-label="<?php echo esc_attr($document['document_title'] ?? 'Меню'); ?>"><div class="menu-viewer-dialog__bar"><button type="button" data-menu-viewer-zoom="-1" aria-label="Уменьшить масштаб">−</button><button type="button" data-menu-viewer-zoom="1" aria-label="Увеличить масштаб">+</button><span data-menu-viewer-index>1 / <?php echo esc_html((string) count($pages)); ?></span><button type="button" data-menu-viewer-close aria-label="Закрыть меню">×</button></div><button type="button" class="menu-viewer-dialog__arrow menu-viewer-dialog__arrow--prev" data-menu-viewer-prev aria-label="Предыдущая страница">←</button><img data-menu-viewer-image alt=""><button type="button" class="menu-viewer-dialog__arrow menu-viewer-dialog__arrow--next" data-menu-viewer-next aria-label="Следующая страница">→</button></dialog><?php else : ?>
        <?php $file_id = $document['document_file'] ?? 0; $file_url = $file_id ? wp_get_attachment_url((int) $file_id) : ''; $link = $document['document_link'] ?? null; if ((!$link || empty($link['url'])) && $file_url) { $link = ['title' => $label, 'url' => $file_url, 'target' => '_blank']; } echo kaifin_link($link, 'menu-viewer__trigger'); ?>
      <?php endif; ?>
    </article>
  <?php endforeach; ?>
</section>
<?php else : ?>
<section class="home-section kaifin-documents">
  <div class="home-section__heading">
    <h2><?php echo esc_html(get_field('documents_title')); ?></h2>
    <?php if (get_field('documents_description')) : ?><p><?php echo esc_html(get_field('documents_description')); ?></p><?php endif; ?>
  </div>
  <div class="kaifin-documents__list">
    <?php foreach ($documents as $document) :
      $file_id = $document['document_file'] ?? 0;
      $file_url = $file_id ? wp_get_attachment_url((int) $file_id) : '';
      $link = $document['document_link'] ?? null;
      if ((!$link || empty($link['url'])) && $file_url) {
          $link = ['title' => $document['document_button_label'] ?? '', 'url' => $file_url, 'target' => '_blank'];
      }
    ?>
      <article class="kaifin-document">
        <?php if ($document['document_number'] ?? '') : ?><span><?php echo esc_html($document['document_number']); ?></span><?php endif; ?>
        <h3><?php echo esc_html($document['document_title'] ?? ''); ?></h3>
        <?php echo kaifin_link($link, 'primary-button'); ?>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
