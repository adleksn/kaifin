<?php
/** ACF Pro field groups registered with the theme, not hidden in a database export. */
defined('ABSPATH') || exit;

add_action('acf/init', static function (): void {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    $text = static fn(string $key, string $label, bool $required = false): array => [
        'key' => $key, 'label' => $label, 'name' => preg_replace('/^field_/', '', $key), 'type' => 'text', 'required' => $required,
    ];
    $textarea = static fn(string $key, string $label): array => [
        'key' => $key, 'label' => $label, 'name' => preg_replace('/^field_/', '', $key), 'type' => 'textarea', 'new_lines' => 'br',
    ];
    $link = static fn(string $key, string $label): array => [
        'key' => $key, 'label' => $label, 'name' => preg_replace('/^field_/', '', $key), 'type' => 'link', 'return_format' => 'array',
    ];
    $image = static fn(string $key, string $label): array => [
        'key' => $key, 'label' => $label, 'name' => preg_replace('/^field_/', '', $key), 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium',
    ];

    acf_add_local_field_group([
        'key' => 'group_kaifin_options', 'title' => 'Кайфын — общие настройки',
        'fields' => [
            $image('field_wordmark', 'Логотип'), $text('field_phone', 'Телефон'), $text('field_email', 'Email'),
            $text('field_footer_address_title', 'Заголовок адреса в футере'), $textarea('field_address', 'Адрес'), $text('field_hours', 'Часы работы'), $text('field_footer_contacts_title', 'Заголовок контактов в футере'), $link('field_header_booking_link', 'Кнопка «Забронировать»'),
            ['key' => 'field_socials', 'label' => 'Социальные сети', 'name' => 'socials', 'type' => 'repeater', 'button_label' => 'Добавить соцсеть', 'sub_fields' => [
                $text('field_social_title', 'Название'), $link('field_social_link', 'Ссылка'), $image('field_social_icon', 'Иконка'),
            ]],
            ['key' => 'field_loyalty_modal_enabled', 'label' => 'Показывать окно программы лояльности', 'name' => 'loyalty_modal_enabled', 'type' => 'true_false', 'ui' => 1],
            $text('field_loyalty_modal_title', 'Заголовок окна'), $textarea('field_loyalty_modal_text', 'Текст окна'), $link('field_loyalty_modal_link', 'Кнопка окна'), $image('field_loyalty_modal_image', 'Фоновое изображение окна'),
        ],
        'location' => [[['param' => 'options_page', 'operator' => '==', 'value' => 'kaifin-settings']]],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kaifin_hero', 'title' => 'Кайфын: первый экран',
        'fields' => [$image('field_hero_background', 'Фоновое изображение'), $text('field_hero_heading', 'Заголовок'), $text('field_hero_address', 'Адрес'), $link('field_hero_primary_link', 'Основная кнопка'), $link('field_hero_secondary_link', 'Вторая кнопка')],
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/kaifin-hero']]],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kaifin_banner', 'title' => 'Кайфын: внутренний баннер',
        'fields' => [$image('field_banner_background', 'Фоновое изображение'), $text('field_banner_eyebrow', 'Надзаголовок'), $text('field_banner_title', 'Заголовок'), $textarea('field_banner_text', 'Текст'), $link('field_banner_primary_link', 'Основная кнопка'), $link('field_banner_secondary_link', 'Дополнительная ссылка')],
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/kaifin-banner']]],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kaifin_story', 'title' => 'Кайфын: история ресторана',
        'fields' => [$image('field_story_image', 'Изображение'), $text('field_story_title', 'Заголовок'), ['key' => 'field_story_text', 'label' => 'Текст', 'name' => 'story_text', 'type' => 'wysiwyg', 'tabs' => 'visual'], $link('field_story_link', 'Ссылка под текстом')],
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/kaifin-story']]],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kaifin_section', 'title' => 'Кайфын: заголовок секции',
        'fields' => [$text('field_section_title', 'Заголовок'), $textarea('field_section_description', 'Описание'), $link('field_section_link', 'Ссылка')],
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/kaifin-section']]],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kaifin_gallery', 'title' => 'Кайфын: галерея',
        'fields' => [$text('field_gallery_title', 'Название галереи'), $textarea('field_gallery_description', 'Описание'), ['key' => 'field_gallery_images', 'label' => 'Фотографии', 'name' => 'gallery_images', 'type' => 'gallery', 'return_format' => 'id', 'preview_size' => 'medium']],
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/kaifin-gallery']]],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kaifin_rooms', 'title' => 'Кайфын: залы ресторана',
        'fields' => [$text('field_rooms_title', 'Заголовок'), $textarea('field_rooms_description', 'Описание'), $textarea('field_rooms_note', 'Примечание под описанием'), ['key' => 'field_rooms_gallery', 'label' => 'Фотографии галереи залов', 'name' => 'rooms_gallery', 'type' => 'gallery', 'return_format' => 'id', 'preview_size' => 'medium'], ['key' => 'field_rooms', 'label' => 'Залы', 'name' => 'rooms', 'type' => 'repeater', 'button_label' => 'Добавить зал', 'sub_fields' => [
            $text('field_room_floor', 'Этаж / подпись'), $text('field_room_title', 'Название'), $textarea('field_room_text', 'Описание'), $image('field_room_image', 'Фото'),
        ]]],
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/kaifin-rooms']]],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kaifin_cards', 'title' => 'Кайфын: карточки',
        'fields' => [$text('field_cards_title', 'Заголовок'), ['key' => 'field_cards', 'label' => 'Карточки', 'name' => 'cards', 'type' => 'repeater', 'button_label' => 'Добавить карточку', 'sub_fields' => [
            $image('field_card_image', 'Изображение'), $text('field_card_title', 'Заголовок'), $textarea('field_card_text', 'Текст'), $link('field_card_link', 'Ссылка'),
        ]]],
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/kaifin-cards']]],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kaifin_facts', 'title' => 'Кайфын: цифры и преимущества',
        'fields' => [$text('field_facts_title', 'Заголовок'), ['key' => 'field_facts', 'label' => 'Пункты', 'name' => 'facts', 'type' => 'repeater', 'button_label' => 'Добавить пункт', 'sub_fields' => [
            $text('field_fact_value', 'Крупное значение'), $text('field_fact_label', 'Подпись'), $image('field_fact_icon', 'Иконка'), $link('field_fact_link', 'Ссылка'),
        ]]],
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/kaifin-facts']]],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kaifin_documents', 'title' => 'Кайфын: документы и меню',
        'fields' => [$text('field_documents_title', 'Заголовок'), $textarea('field_documents_description', 'Описание'), ['key' => 'field_documents', 'label' => 'Документы', 'name' => 'documents', 'type' => 'repeater', 'button_label' => 'Добавить документ', 'sub_fields' => [
            $text('field_document_number', 'Номер / метка'), $text('field_document_title', 'Название'), ['key' => 'field_document_pages', 'label' => 'Страницы меню для просмотра', 'name' => 'document_pages', 'type' => 'gallery', 'return_format' => 'id', 'preview_size' => 'medium', 'instructions' => 'Изображения страниц выводятся в том же порядке, в котором открываются в меню.'], ['key' => 'field_document_file', 'label' => 'Файл', 'name' => 'document_file', 'type' => 'file', 'return_format' => 'id'], $text('field_document_button_label', 'Подпись кнопки файла'), $link('field_document_link', 'Внешняя ссылка / кнопка'),
        ]]],
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/kaifin-documents']]],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kaifin_form', 'title' => 'Кайфын: форма заявки',
        'fields' => [$text('field_form_title', 'Заголовок'), $textarea('field_form_text', 'Текст'), $text('field_form_submit_label', 'Текст кнопки'), $text('field_form_success_text', 'Сообщение после успеха'), $text('field_form_error_text', 'Сообщение при ошибке'), ['key' => 'field_form_fields', 'label' => 'Поля формы', 'name' => 'form_fields', 'type' => 'repeater', 'button_label' => 'Добавить поле', 'sub_fields' => [
            $text('field_form_field_label', 'Подпись'), $text('field_form_field_name', 'Техническое имя (латиницей)'), $text('field_form_field_placeholder', 'Подсказка'), ['key' => 'field_form_field_type', 'label' => 'Тип', 'name' => 'form_field_type', 'type' => 'select', 'choices' => ['text' => 'Текст', 'tel' => 'Телефон', 'email' => 'Email', 'number' => 'Число', 'date' => 'Дата', 'select' => 'Список', 'textarea' => 'Многострочный текст'], 'default_value' => 'text'], $textarea('field_form_field_options', 'Варианты списка (один вариант на строку)'), ['key' => 'field_form_field_required', 'label' => 'Обязательное', 'name' => 'form_field_required', 'type' => 'true_false', 'ui' => 1],
        ]]],
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/kaifin-form']]],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kaifin_faq', 'title' => 'Кайфын: FAQ',
        'fields' => [$text('field_faq_title', 'Заголовок'), ['key' => 'field_faq_items', 'label' => 'Вопросы', 'name' => 'faq_items', 'type' => 'repeater', 'button_label' => 'Добавить вопрос', 'sub_fields' => [$text('field_faq_question', 'Вопрос'), $textarea('field_faq_answer', 'Ответ')]]],
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/kaifin-faq']]],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kaifin_contacts', 'title' => 'Кайфын: контакты и карта',
        'fields' => [
            $text('field_contacts_title', 'Заголовок'), $textarea('field_contacts_text', 'Вступительный текст'),
            ['key' => 'field_contact_items', 'label' => 'Реквизиты', 'name' => 'contact_items', 'type' => 'repeater', 'button_label' => 'Добавить реквизит', 'sub_fields' => [$text('field_contact_label', 'Подпись'), $textarea('field_contact_value', 'Значение'), $link('field_contact_link', 'Ссылка (необязательно)')]],
            $text('field_contacts_map_url', 'URL встраиваемой карты'), $text('field_contacts_map_title', 'Название карты для доступности'), $text('field_contacts_route_title', 'Заголовок под картой'), $textarea('field_contacts_route_text', 'Текст под картой'), $link('field_contacts_route_link', 'Кнопка маршрута'),
        ],
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/kaifin-contacts']]],
    ]);

    acf_add_local_field_group([
        'key' => 'group_kaifin_cta', 'title' => 'Кайфын: призыв к действию',
        'fields' => [$text('field_cta_title', 'Заголовок'), $textarea('field_cta_text', 'Текст'), $link('field_cta_link', 'Кнопка'), $image('field_cta_background', 'Фоновое изображение')],
        'location' => [[['param' => 'block', 'operator' => '==', 'value' => 'acf/kaifin-cta']]],
    ]);
});
