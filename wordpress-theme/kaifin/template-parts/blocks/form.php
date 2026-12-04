<?php
$fields = get_field('form_fields') ?: [];
$form_state = isset($_GET['form']) ? sanitize_key(wp_unslash($_GET['form'])) : '';
$is_banquet_form = is_page('banquet');
?>
<section id="<?php echo $is_banquet_form ? 'banquet-request' : 'kaifin-form'; ?>" class="<?php echo $is_banquet_form ? 'banquet-request' : 'home-section kaifin-form'; ?>">
  <?php if ($is_banquet_form) : ?><form class="demo-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
    <div class="demo-form__head"><h2><?php echo esc_html(get_field('form_title')); ?></h2><?php if (get_field('form_text')) : ?><p><?php echo esc_html(get_field('form_text')); ?></p><?php endif; ?></div>
    <?php if ($form_state === 'success') : ?><p class="kaifin-form__notice" role="status"><?php echo esc_html(get_field('form_success_text')); ?></p><?php elseif ($form_state === 'error') : ?><p class="kaifin-form__notice" role="alert"><?php echo esc_html(get_field('form_error_text')); ?></p><?php endif; ?>
    <div class="demo-form__fields">
      <input type="hidden" name="action" value="kaifin_form_submit"><?php wp_nonce_field('kaifin_form_submit', 'kaifin_form_nonce'); ?>
      <?php foreach ($fields as $field) :
        $label = (string) ($field['form_field_label'] ?? '');
        $name = sanitize_key((string) ($field['form_field_name'] ?? '')) ?: 'field_' . wp_rand(100, 999);
        $type = in_array($field['form_field_type'] ?? 'text', ['text', 'tel', 'email', 'number', 'date', 'select', 'textarea'], true) ? $field['form_field_type'] : 'text';
        $wide = $type === 'textarea';
        // ACF keeps editor-entered line breaks, while Gutenberg's block
        // comment transport can normalise them in seeded content. Supporting
        // a pipe as well keeps the editable select choices intact either way.
        $options = preg_split('/\\R|\\|/', (string) ($field['form_field_options'] ?? '')) ?: [];
      ?><label<?php echo $wide ? ' class="demo-form__wide"' : ''; ?>><?php echo esc_html($label); ?>
        <?php if ($type === 'textarea') : ?><textarea name="kaifin_form[<?php echo esc_attr($label ?: $name); ?>]" placeholder="<?php echo esc_attr($field['form_field_placeholder'] ?? ''); ?>"<?php echo !empty($field['form_field_required']) ? ' required' : ''; ?>></textarea>
        <?php elseif ($type === 'select') : ?><select name="kaifin_form[<?php echo esc_attr($label ?: $name); ?>]"<?php echo !empty($field['form_field_required']) ? ' required' : ''; ?>><option value=""><?php echo esc_html($field['form_field_placeholder'] ?? 'Выберите вариант'); ?></option><?php foreach (array_filter($options) as $option) : ?><option><?php echo esc_html(trim($option)); ?></option><?php endforeach; ?></select>
        <?php else : ?><input type="<?php echo esc_attr($type); ?>" name="kaifin_form[<?php echo esc_attr($label ?: $name); ?>]" placeholder="<?php echo esc_attr($field['form_field_placeholder'] ?? ''); ?>"<?php echo $type === 'number' ? ' min="1"' : ''; ?><?php echo !empty($field['form_field_required']) ? ' required' : ''; ?>><?php endif; ?>
      </label><?php endforeach; ?>
      <label class="demo-form__wide checkbox-line"><input type="checkbox" name="kaifin_form[Согласие]" required><span>Согласен(на) с <a href="<?php echo esc_url(home_url('/privacy/')); ?>">политикой конфиденциальности</a>.</span></label>
      <button type="submit"><?php echo esc_html(get_field('form_submit_label') ?: __('Оставить заявку', 'kaifin')); ?></button>
    </div>
  </form><?php else : ?>
  <div class="home-section__heading"><h2><?php echo esc_html(get_field('form_title')); ?></h2><?php if (get_field('form_text')) : ?><p><?php echo esc_html(get_field('form_text')); ?></p><?php endif; ?></div>
  <?php if ($form_state === 'success') : ?><p class="kaifin-form__notice" role="status"><?php echo esc_html(get_field('form_success_text')); ?></p><?php elseif ($form_state === 'error') : ?><p class="kaifin-form__notice" role="alert"><?php echo esc_html(get_field('form_error_text')); ?></p><?php endif; ?>
  <form class="kaifin-form__fields" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
    <input type="hidden" name="action" value="kaifin_form_submit">
    <?php wp_nonce_field('kaifin_form_submit', 'kaifin_form_nonce'); ?>
    <?php foreach ($fields as $field) :
      $label = (string) ($field['form_field_label'] ?? '');
      $name = sanitize_key((string) ($field['form_field_name'] ?? '')) ?: 'field_' . wp_rand(100, 999);
      $type = in_array($field['form_field_type'] ?? 'text', ['text', 'tel', 'email', 'date', 'textarea'], true) ? $field['form_field_type'] : 'text';
    ?>
      <label class="kaifin-form__field"><span><?php echo esc_html($label); ?></span>
        <?php if ($type === 'textarea') : ?><textarea name="kaifin_form[<?php echo esc_attr($label ?: $name); ?>]" placeholder="<?php echo esc_attr($field['form_field_placeholder'] ?? ''); ?>"<?php echo !empty($field['form_field_required']) ? ' required' : ''; ?>></textarea>
        <?php else : ?><input type="<?php echo esc_attr($type); ?>" name="kaifin_form[<?php echo esc_attr($label ?: $name); ?>]" placeholder="<?php echo esc_attr($field['form_field_placeholder'] ?? ''); ?>"<?php echo !empty($field['form_field_required']) ? ' required' : ''; ?>><?php endif; ?>
      </label>
    <?php endforeach; ?>
    <button class="primary-button" type="submit"><?php echo esc_html(get_field('form_submit_label') ?: __('Отправить заявку', 'kaifin')); ?></button>
  </form><?php endif; ?>
</section>
