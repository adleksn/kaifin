<?php $facts = get_field('facts') ?: []; ?>
<?php if (is_page('booking') && get_field('facts_title') === 'Онлайн-бронирование') : $note = $facts[0] ?? []; ?>
<section class="booking-note"><p><?php echo esc_html(get_field('facts_title')); ?></p><strong><?php echo esc_html($note['fact_value'] ?? 'Через RestoPlace'); ?></strong><?php if ($note['fact_label'] ?? '') : ?><span><?php echo esc_html($note['fact_label']); ?></span><?php endif; ?><a href="tel:84955226768">8 495 522-67-68</a></section>
<?php elseif (is_page('restaurant')) : ?>
<section class="facts"><?php foreach ($facts as $fact) : ?><div><?php if ($fact['fact_value'] ?? '') : ?><strong class="facts__description"><?php echo esc_html($fact['fact_value']); ?></strong><?php endif; ?><?php if ($fact['fact_label'] ?? '') : ?><strong class="facts__description"><?php echo esc_html($fact['fact_label']); ?></strong><?php endif; ?></div><?php endforeach; ?></section>
<?php else : ?>
<section class="home-section kaifin-facts">
  <?php if (get_field('facts_title')) : ?><div class="home-section__heading"><h2><?php echo esc_html(get_field('facts_title')); ?></h2></div><?php endif; ?>
  <div class="kaifin-facts__grid">
    <?php foreach ($facts as $fact) : ?>
      <article class="kaifin-fact">
        <?php echo kaifin_image($fact['fact_icon'] ?? null, 'thumbnail', 'kaifin-fact__icon'); ?>
        <?php if ($fact['fact_value'] ?? '') : ?><strong><?php echo esc_html($fact['fact_value']); ?></strong><?php endif; ?>
        <?php if ($fact['fact_label'] ?? '') : ?><span><?php echo esc_html($fact['fact_label']); ?></span><?php endif; ?>
        <?php echo kaifin_link($fact['fact_link'] ?? null, 'text-link'); ?>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
