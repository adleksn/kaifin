<?php
defined('ABSPATH') || exit;
$address = get_field('address', 'option');
$hours = get_field('hours', 'option');
$phone = get_field('phone', 'option');
$email = get_field('email', 'option');
$socials = get_field('socials', 'option');
$footer_address_title = get_field('footer_address_title', 'option');
$footer_contacts_title = get_field('footer_contacts_title', 'option');
$modal_enabled = (bool) get_field('loyalty_modal_enabled', 'option');
$modal_title = get_field('loyalty_modal_title', 'option');
$modal_text = get_field('loyalty_modal_text', 'option');
$modal_link = get_field('loyalty_modal_link', 'option');
$modal_image = get_field('loyalty_modal_image', 'option');
?>
</main>
<footer id="contacts" class="site-footer">
  <div class="footer-meta">
    <div class="footer-meta__address"><strong><?php echo esc_html($footer_address_title); ?></strong><p><?php echo esc_html($address); ?></p><p><?php echo esc_html($hours); ?></p></div>
    <div class="footer-meta__contacts"><strong><?php echo esc_html($footer_contacts_title); ?></strong>
      <a href="tel:84955226768">8 495 522-67-68</a>
      <?php if ($email) : ?><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a><?php endif; ?>
      <a class="footer-loyalty-link" href="<?php echo esc_url(home_url('/loyalty/')); ?>">Программа лояльности</a>
      <div class="footer-socials" aria-label="<?php esc_attr_e('Социальные сети', 'kaifin'); ?>">
        <a href="https://vk.ru/kaifin_rest" aria-label="Кайфын во ВКонтакте" target="_blank" rel="noreferrer"><svg class="footer-socials__vk-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.79 16.24s.29-.03.44-.19c.14-.15.13-.43.13-.43s-.02-1.32.59-1.51c.6-.19 1.38 1.27 2.2 1.84.62.43 1.09.33 1.09.33l2.2-.03s1.15-.07.61-.98c-.05-.08-.32-.67-1.64-1.89-1.38-1.28-1.2-1.07.47-3.29 1.01-1.35 1.42-2.17 1.29-2.52-.12-.33-.86-.25-.86-.25l-2.48.02s-.18-.03-.32.06c-.13.08-.22.28-.22.28s-.39 1.04-.92 1.93c-1.1 1.87-1.55 1.97-1.73 1.85-.42-.27-.32-1.09-.32-1.68 0-1.83.28-2.59-.54-2.78-.27-.07-.47-.11-1.16-.12-.88-.01-1.63 0-2.05.21-.28.14-.5.45-.37.46.17.02.54.1.74.37.26.35.25 1.13.25 1.13s.15 2.09-.35 2.35c-.34.18-.8-.19-1.8-1.88-.51-.87-.89-1.83-.89-1.83s-.07-.18-.21-.28c-.16-.12-.38-.15-.38-.15l-2.35.02s-.35.01-.48.16c-.12.14-.01.43-.01.43s1.84 4.31 3.93 6.48c1.91 1.99 4.09 1.86 4.09 1.86h.99Z" /></svg><span>ВКонтакте</span></a>
        <a href="https://t.me/kaifin_restaurant" aria-label="Кайфын в Telegram" target="_blank" rel="noreferrer"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m21.7 3.2-3.1 17.2c-.2 1.2-.9 1.5-1.8.9l-5-3.7-2.4 2.3c-.3.3-.5.5-1 .5l.3-5 9-8.1c.4-.4-.1-.6-.6-.3L6 13.9 1.2 12.4c-1.1-.3-1.1-1.1.2-1.6L20 3.7c.9-.3 1.7.2 1.7 1.2Z" /></svg><span>Telegram</span></a>
      </div>
    </div>
  </div>
</footer>
<dialog class="restoplace-modal" aria-labelledby="restoplace-modal-title">
  <div class="restoplace-modal__panel"><div class="restoplace-modal__bar"><span id="restoplace-modal-title">Бронирование стола</span><button class="restoplace-modal__close" type="button" aria-label="Закрыть окно бронирования">×</button></div><iframe class="restoplace-modal__frame" title="Онлайн-бронирование столика" data-src="https://882300.restoplace.ws/"></iframe></div>
</dialog>
<?php if ($modal_enabled && $modal_title) : ?>
  <dialog class="loyalty-modal" id="loyalty-modal" aria-labelledby="loyalty-title">
    <button class="modal-close" type="button" aria-label="<?php esc_attr_e('Закрыть окно', 'kaifin'); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg></button>
    <a class="loyalty-modal__label eyebrow" href="<?php echo esc_url(home_url('/loyalty/')); ?>"><?php esc_html_e('Программа лояльности', 'kaifin'); ?></a>
    <h2 id="loyalty-title"><?php echo esc_html($modal_title); ?></h2>
    <?php if ($modal_text) : ?><p class="loyalty-modal__offer"><?php echo esc_html($modal_text); ?></p><?php endif; ?>
    <?php echo kaifin_link($modal_link, 'loyalty-register primary-button'); ?>
  </dialog>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
