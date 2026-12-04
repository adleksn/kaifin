<?php
/**
 * Kaifin theme bootstrap.
 * All editable page content is provided by registered ACF Gutenberg blocks.
 */

defined('ABSPATH') || exit;

define('KAIFIN_VERSION', '1.0.0');
define('KAIFIN_DIR', get_template_directory());
define('KAIFIN_URI', get_template_directory_uri());

require_once KAIFIN_DIR . '/inc/acf-fields.php';
require_once KAIFIN_DIR . '/inc/onboarding.php';

add_action('after_setup_theme', static function (): void {
    load_theme_textdomain('kaifin', KAIFIN_DIR . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor.css');
    register_nav_menus([
        'primary' => __('Основное меню', 'kaifin'),
        'footer'  => __('Меню в футере', 'kaifin'),
    ]);
});

add_action('wp_enqueue_scripts', static function (): void {
    $asset_version = static fn(string $asset): string => (string) (filemtime(KAIFIN_DIR . $asset) ?: KAIFIN_VERSION);
    wp_enqueue_style('kaifin-global', KAIFIN_URI . '/assets/css/global.css', [], $asset_version('/assets/css/global.css'));
    wp_enqueue_style('kaifin-content', KAIFIN_URI . '/assets/css/content.css', ['kaifin-global'], $asset_version('/assets/css/content.css'));
    wp_enqueue_style('kaifin-wordpress', KAIFIN_URI . '/assets/css/wordpress.css', ['kaifin-content'], $asset_version('/assets/css/wordpress.css'));
    wp_enqueue_script('kaifin-theme', KAIFIN_URI . '/assets/js/theme.js', [], $asset_version('/assets/js/theme.js'), true);
});

/** Return a normalised ACF link value. */
function kaifin_link(?array $link, string $class = ''): string {
    if (!$link || empty($link['url'])) {
        return '';
    }
    return sprintf(
        '<a class="%1$s" href="%2$s" target="%3$s">%4$s</a>',
        esc_attr($class),
        esc_url($link['url']),
        esc_attr($link['target'] ?? '_self'),
        esc_html($link['title'] ?: $link['url'])
    );
}

function kaifin_image($image, string $size = 'large', string $class = '', string $fallback_alt = ''): string {
    if (!$image) {
        return '';
    }
    $id = is_array($image) ? (int) ($image['ID'] ?? 0) : (int) $image;
    if (!$id) {
        return '';
    }
    return wp_get_attachment_image($id, $size, false, [
        'class' => $class,
        'alt' => $fallback_alt ?: get_post_meta($id, '_wp_attachment_image_alt', true),
        'loading' => 'lazy',
    ]);
}

/**
 * Built-in fallback marks keep a social link recognisable until an editor
 * selects a replacement image in the ACF repeater.  The image field always
 * takes priority, so this does not prevent full visual editing in WordPress.
 */
function kaifin_social_icon(string $network, string $class = ''): string {
    $network = mb_strtolower(trim($network));
    if (!str_contains($network, 'вконтакте') && !str_contains($network, 'vk.ru') && $network !== 'vk') {
        return '';
    }

    return sprintf(
        '<svg class="%1$s" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12.79 16.24s.29-.03.44-.19c.14-.15.13-.43.13-.43s-.02-1.32.59-1.51c.6-.19 1.38 1.27 2.2 1.84.62.43 1.09.33 1.09.33l2.2-.03s1.15-.07.61-.98c-.05-.08-.32-.67-1.64-1.89-1.38-1.28-1.2-1.07.47-3.29 1.01-1.35 1.42-2.17 1.29-2.52-.12-.33-.86-.25-.86-.25l-2.48.02s-.18-.03-.32.06c-.13.08-.22.28-.22.28s-.39 1.04-.92 1.93c-1.1 1.87-1.55 1.97-1.73 1.85-.42-.27-.32-1.09-.32-1.68 0-1.83.28-2.59-.54-2.78-.27-.07-.47-.11-1.16-.12-.88-.01-1.63 0-2.05.21-.28.14-.5.45-.37.46.17.02.54.1.74.37.26.35.25 1.13.25 1.13s.15 2.09-.35 2.35c-.34.18-.8-.19-1.8-1.88-.51-.87-.89-1.83-.89-1.83s-.07-.18-.21-.28c-.16-.12-.38-.15-.38-.15l-2.35.02s-.35.01-.48.16c-.12.14-.01.43-.01.43s1.84 4.31 3.93 6.48c1.91 1.99 4.09 1.86 4.09 1.86h.99Z" /></svg>',
        esc_attr($class)
    );
}

add_action('acf/init', static function (): void {
    if (!function_exists('acf_register_block_type')) {
        return;
    }

    foreach ([
        'hero' => ['name' => 'kaifin-hero', 'title' => 'Кайфын: первый экран'],
        'banner' => ['name' => 'kaifin-banner', 'title' => 'Кайфын: внутренний баннер'],
        'story' => ['name' => 'kaifin-story', 'title' => 'Кайфын: история ресторана'],
        'section' => ['name' => 'kaifin-section', 'title' => 'Кайфын: заголовок секции'],
        'gallery' => ['name' => 'kaifin-gallery', 'title' => 'Кайфын: галерея'],
        'rooms' => ['name' => 'kaifin-rooms', 'title' => 'Кайфын: залы ресторана'],
        'cards' => ['name' => 'kaifin-cards', 'title' => 'Кайфын: карточки'],
        'facts' => ['name' => 'kaifin-facts', 'title' => 'Кайфын: цифры и преимущества'],
        'documents' => ['name' => 'kaifin-documents', 'title' => 'Кайфын: документы и меню'],
        'form' => ['name' => 'kaifin-form', 'title' => 'Кайфын: форма заявки'],
        'faq' => ['name' => 'kaifin-faq', 'title' => 'Кайфын: вопросы и ответы'],
        'contacts' => ['name' => 'kaifin-contacts', 'title' => 'Кайфын: контакты и карта'],
        'cta' => ['name' => 'kaifin-cta', 'title' => 'Кайфын: призыв к действию'],
    ] as $template => $block) {
        acf_register_block_type([
            'name' => $block['name'],
            'title' => __($block['title'], 'kaifin'),
            'description' => __('Редактируемый блок темы Кайфын.', 'kaifin'),
            'category' => 'kaifin',
            'icon' => 'store',
            'keywords' => ['kaifin', 'кайфын', 'restaurant'],
            'render_template' => KAIFIN_DIR . '/template-parts/blocks/' . $template . '.php',
            'mode' => 'preview',
            'supports' => ['align' => ['wide', 'full'], 'jsx' => true],
        ]);
    }
});

add_filter('block_categories_all', static function (array $categories): array {
    array_unshift($categories, ['slug' => 'kaifin', 'title' => __('Кайфын', 'kaifin'), 'icon' => 'store']);
    return $categories;
});

/** Keep front-end enquiries available to managers in the WordPress dashboard. */
add_action('init', static function (): void {
    register_post_type('kaifin_request', [
        'labels' => [
            'name' => 'Заявки с сайта',
            'singular_name' => 'Заявка с сайта',
            'menu_name' => 'Заявки с сайта',
            'add_new_item' => 'Добавить заявку',
            'edit_item' => 'Просмотреть заявку',
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => ['title', 'editor'],
        'menu_icon' => 'dashicons-email-alt',
        'menu_position' => 25,
    ]);
});

add_action('acf/init', static function (): void {
    if (!function_exists('acf_add_options_page')) {
        return;
    }
    acf_add_options_page([
        'page_title' => __('Настройки сайта Кайфын', 'kaifin'),
        'menu_title' => __('Кайфын', 'kaifin'),
        'menu_slug' => 'kaifin-settings',
        'capability' => 'edit_theme_options',
        'redirect' => false,
        'position' => 60,
        'icon_url' => 'dashicons-store',
    ]);
});

/** The static website treats /delivery as a direct gateway to the delivery app. */
add_action('template_redirect', static function (): void {
    if (is_page('delivery')) {
        wp_redirect('https://kaifin-delivery.ru/', 302, 'Kaifin');
        exit;
    }
});

/** Send a front-end form request configured by the editable ACF block. */
add_action('admin_post_nopriv_kaifin_form_submit', 'kaifin_handle_form_submission');
add_action('admin_post_kaifin_form_submit', 'kaifin_handle_form_submission');
function kaifin_handle_form_submission(): void {
    if (!isset($_POST['kaifin_form_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['kaifin_form_nonce'])), 'kaifin_form_submit')) {
        wp_die(esc_html__('Не удалось проверить форму. Попробуйте ещё раз.', 'kaifin'), 403);
    }

    $return_url = wp_get_referer() ?: home_url('/');
    $entries = isset($_POST['kaifin_form']) && is_array($_POST['kaifin_form']) ? wp_unslash($_POST['kaifin_form']) : [];
    $lines = [];
    foreach ($entries as $label => $value) {
        $label = sanitize_text_field((string) $label);
        $value = is_array($value) ? implode(', ', array_map('sanitize_text_field', $value)) : sanitize_textarea_field((string) $value);
        if ($label !== '' && $value !== '') {
            $lines[] = $label . ': ' . $value;
        }
    }
    $body = implode("\n", $lines);
    $request_id = wp_insert_post([
        'post_type' => 'kaifin_request',
        'post_status' => 'publish',
        'post_title' => 'Заявка от ' . wp_date('d.m.Y H:i'),
        'post_content' => $body,
    ], true);

    if (is_wp_error($request_id)) {
        wp_safe_redirect(add_query_arg('form', 'error', $return_url) . '#kaifin-form');
        exit;
    }

    $recipient = sanitize_email((string) get_field('email', 'option')) ?: get_option('admin_email');
    wp_mail($recipient, __('Новая заявка с сайта «Кайфын»', 'kaifin'), $body);
    wp_safe_redirect(add_query_arg('form', 'success', $return_url) . '#kaifin-form');
    exit;
}
