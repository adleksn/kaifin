<?php
/** Starter content for a fresh Local installation. */
defined('ABSPATH') || exit;

if (defined('WP_CLI') && WP_CLI) {
    WP_CLI::add_command('kaifin seed', static function (): void {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';

        /** Import a bundled asset only once, then return its attachment ID. */
        $import_asset = static function (string $relative_path): int {
            $source = KAIFIN_DIR . '/assets/images/' . ltrim($relative_path, '/');
            if (!is_readable($source)) {
                WP_CLI::warning('Не найден ассет: ' . $relative_path);
                return 0;
            }
            $filename = basename($source);
            $existing = get_posts([
                'post_type' => 'attachment', 'posts_per_page' => 1, 'fields' => 'ids',
                'meta_key' => '_wp_attached_file', 'meta_value' => $filename, 'meta_compare' => 'LIKE',
            ]);
            if ($existing) {
                return (int) $existing[0];
            }
            $sideload = ['name' => $filename, 'tmp_name' => $source, 'error' => 0, 'size' => filesize($source)];
            $upload = wp_handle_sideload($sideload, ['test_form' => false]);
            if (!empty($upload['error'])) {
                WP_CLI::warning('Не удалось импортировать ' . $filename . ': ' . $upload['error']);
                return 0;
            }
            $attachment_id = wp_insert_attachment([
                'post_mime_type' => $upload['type'], 'post_title' => pathinfo($filename, PATHINFO_FILENAME), 'post_status' => 'inherit',
            ], $upload['file']);
            if (is_wp_error($attachment_id)) {
                WP_CLI::warning('Не удалось создать вложение: ' . $filename);
                return 0;
            }
            // Source photographs are intentionally kept at their supplied dimensions.
            // Generating every intermediate size during initial installation can exceed
            // the shared hosting memory limit for the high-resolution gallery assets.
            wp_update_attachment_metadata($attachment_id, []);
            return (int) $attachment_id;
        };
        $media = [
            'hero' => $import_asset('brand/home-banner.jpg'),
            'story' => $import_asset('brief/restaurant-chef.png'),
            'pasta' => $import_asset('kitchen/01-pasta.jpg'),
            'syrniki' => $import_asset('kitchen/02-syrniki.png'),
            'carbonara' => $import_asset('kitchen/03-pasta-carbonara.png'),
            'aquarium' => $import_asset('aquarium.png'),
            'bar' => $import_asset('hookah-bar.png'),
            'booking' => $import_asset('old-site/hall-hookah.jpg'),
            'banquet' => $import_asset('banquet-hall.png'),
            'banquet_menu_one' => $import_asset('banquet/menu-1-preview.webp'),
            'banquet_menu_two' => $import_asset('banquet/menu-2-preview.webp'),
            'loyalty_program' => $import_asset('brand/loyalty-program.jpg'),
            'first_floor_hero' => $import_asset('banquet/panoramic.jpg'),
            'second_floor_hero' => $import_asset('banquet/second-floor.jpg'),
            'wordmark' => $import_asset('brand/kaifyn-official-wordmark.png'),
            'about' => $import_asset('about-restaurant.png'),
            'kids' => $import_asset('brief/kids-room.png'),
            'interior_one' => $import_asset('old-site/restaurant-interior-2.jpg'),
            'interior_two' => $import_asset('old-site/restaurant-interior-3.jpg'),
            'team_chef' => $import_asset('brief/team-pavel-grankin.png'),
            'team_service' => $import_asset('brief/team-service-1.png'),
            'team_bar' => $import_asset('brief/team-bar.png'),
            'team_kitchen' => $import_asset('brief/team-kitchen-2.png'),
        ];
        $menu_files = [
            'main' => $import_asset('../documents/Основное меню.pdf'),
            'kids' => $import_asset('../documents/Детское меню.pdf'),
            'hookah' => $import_asset('../documents/меню кальянов копия 7.pdf'),
            'banquet' => $import_asset('banquet/banquet-menu.pdf'),
        ];
        $kitchen_images = array_values(array_filter(array_map(
            static fn(int $number): int => $import_asset(sprintf('kitchen/%02d-%s', $number, [
                1 => 'pasta.jpg', 2 => 'syrniki.png', 3 => 'pasta-carbonara.png', 4 => 'burger.png', 5 => 'salad.png',
                6 => 'snacks.png', 7 => 'chicken.png', 8 => 'noodles.png', 9 => 'beef.png', 10 => 'sushi.png',
            ][$number])),
            range(1, 10)
        )));
        $floor_galleries = [
            'aquarium' => array_values(array_filter(array_map(static fn(int $number): int => $import_asset(sprintf('halls/aquarium/aquarium-%02d.jpg', $number)), range(1, 7)))),
            'bar' => array_values(array_filter(array_map(static fn(int $number): int => $import_asset(sprintf('halls/bar/bar-%02d.jpg', $number)), range(1, 7)))),
            'banquet' => array_values(array_filter(array_map(static fn(int $number): int => $import_asset(sprintf('halls/banquet/banquet-%02d.jpg', $number)), range(1, 9)))),
            'menu' => array_values(array_filter([$import_asset('banquet/menu-1.jpg'), $import_asset('banquet/menu-2.jpg')])),
        ];

        $block = static function (string $name, array $data): array {
            return ['blockName' => 'acf/' . $name, 'attrs' => ['data' => $data, 'mode' => 'preview'], 'innerBlocks' => [], 'innerHTML' => '', 'innerContent' => []];
        };

        $content = serialize_blocks([
            $block('kaifin-hero', [
                'hero_background' => $media['hero'],
                'hero_heading' => 'Ресторан китайской и европейской кухни',
                'hero_address' => 'Балашиха, мкр. Ольгино, ул. Жилгородок, 43А',
                'hero_primary_link' => ['title' => 'Бронь стола', 'url' => 'tel:84955226768', 'target' => ''],
                'hero_secondary_link' => ['title' => 'Доставка', 'url' => 'https://kaifin-delivery.ru/', 'target' => '_blank'],
            ]),
            $block('kaifin-story', [
                'story_image' => $media['story'],
                'story_title' => 'Ресторан «Кайфын» — место встречи',
                'story_text' => "Веками Восток и Запад соединял знаменитый Шёлковый путь — маршрут, что переплетал культуры, традиции и вкусы.\n\nОн вдохновил нас на создание пространства, в котором гармонично сочетаются плавные линии, природные фактуры, и кухни разных уголков мира. Образы маршрутов в интерьере напоминают о движении, соединении культур.\n\n«Кайфын» — это место, где Восток и Запад встречаются за одним столом. Здесь можно открыть для себя новые вкусы и иначе взглянуть на привычные блюда.",
            ]),
            $block('kaifin-gallery', [
                'gallery_title' => 'Кухня',
                'gallery_description' => 'Паназиатская и европейская кухни — от неспешного обеда до праздничного ужина.',
                'gallery_images' => $kitchen_images,
            ]),
            $block('kaifin-rooms', [
                'rooms_title' => 'Залы ресторана',
                'rooms_description' => 'Пространства для семейных встреч, камерного отдыха и торжественных событий.',
                'rooms_note' => 'Для маленьких гостей предусмотрена детская комната, а для родителей — возможность неспешно насладиться любимыми блюдами.',
                'rooms_gallery' => [$floor_galleries['aquarium'][0], $floor_galleries['bar'][0], $floor_galleries['banquet'][0], $floor_galleries['aquarium'][2]],
                'rooms' => [
                    ['room_floor' => '1 этаж', 'room_title' => 'Зал «Аквариум»', 'room_text' => 'Просторный и уютный светлый зал с аквариумом. Тёплое освещение, натуральное дерево и спокойные оттенки создают комфортную атмосферу для семейного ужина, встречи с друзьями или неспешного обеда. В тёплое время года доступна также летняя терраса.', 'room_image' => $media['aquarium']],
                    ['room_floor' => '1 этаж', 'room_title' => 'Зал «Бар»', 'room_text' => 'Камерное пространство с уютной вечерней атмосферой и выразительной барной зоной. Тёплый свет, кирпичная отделка и тёмные оттенки интерьера создают спокойную и немного более приватную обстановку. Для гостей 18+ предусмотрен лаунж-формат отдыха с дымными коктейлями.', 'room_image' => $media['bar']],
                    ['room_floor' => '2 этаж', 'room_title' => 'Банкетный зал', 'room_text' => 'Зал на втором этаже — идеальное место для проведения банкетов. Благородные пастельно-фиолетовые и белые тона, атмосферное освещение, мягкое цветовое оформление стен создают торжественную обстановку. Зал оборудован танцполом с профессиональным звуковым и световым оборудованием. Мы с радостью организуем корпоративные мероприятия, презентации, юбилеи, торжества, банкеты и фуршеты, свадьбы с численностью гостей до 150 человек.', 'room_image' => $media['banquet']],
                ],
            ]),
        ]);

        $page = get_page_by_path('home');
        $page_id = wp_insert_post([
            'ID' => $page ? $page->ID : 0,
            'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Главная', 'post_name' => 'home', 'post_content' => $content,
        ]);
        update_option('show_on_front', 'page');
        update_option('page_on_front', $page_id);

        // Every route is a normal WordPress page whose visible content is a
        // Gutenberg block stack, rather than a fixed template or source file.
        // Public routes deliberately mirror the approved source site: home,
        // banquet and loyalty only. Supporting media remains editable in ACF.
        $page_specs = [
            'banquet' => ['title' => 'Банкеты', 'heading' => 'Праздничные мероприятия в ресторане Кайфын', 'text' => 'Проведите свадьбу, юбилей, день рождения или корпоратив в отдельном банкетном зале.', 'cta' => 'Забронировать мероприятие', 'url' => home_url('/booking/')],
            'loyalty' => ['title' => 'Программа лояльности', 'heading' => 'Дарим 500 бонусов', 'text' => 'Зарегистрируйтесь в программе лояльности и получайте бонусы за каждый визит.', 'cta' => 'Зарегистрироваться', 'url' => 'https://bti.xyz/wDEeWR'],
        ];
        foreach ($page_specs as $slug => $spec) {
            $existing = get_page_by_path($slug);
            $page_content = serialize_blocks([
                $block('kaifin-section', [
                    'section_title' => $spec['heading'],
                    'section_description' => $spec['text'],
                    'section_link' => ['title' => $spec['cta'], 'url' => $spec['url'], 'target' => ''],
                ]),
                $block('kaifin-cta', [
                    'cta_title' => $spec['cta'],
                    'cta_text' => 'Ссылка, подпись и оформление кнопки доступны для изменения в этом блоке.',
                    'cta_link' => ['title' => $spec['cta'], 'url' => $spec['url'], 'target' => str_starts_with($spec['url'], 'http') ? '_blank' : ''],
                    'cta_background' => $media['hero'],
                ]),
            ]);
            if ($slug === 'menu') {
                $page_content = serialize_blocks([
                    $block('kaifin-documents', [
                        'documents_title' => 'Меню ресторана',
                        'documents_description' => 'Добавляйте, удаляйте и меняйте порядок документов в повторителе этого блока.',
                        'documents' => [
                            ['document_number' => '01', 'document_title' => 'Основное меню', 'document_file' => $menu_files['main'], 'document_button_label' => 'Открыть меню', 'document_link' => null],
                            ['document_number' => '02', 'document_title' => 'Детское меню', 'document_file' => $menu_files['kids'], 'document_button_label' => 'Открыть меню', 'document_link' => null],
                            ['document_number' => '03', 'document_title' => 'Кальянное меню', 'document_file' => $menu_files['hookah'], 'document_button_label' => 'Открыть меню', 'document_link' => null],
                            ['document_number' => '04', 'document_title' => 'Банкетное меню', 'document_file' => $menu_files['banquet'], 'document_button_label' => 'Открыть меню', 'document_link' => null],
                        ],
                    ]),
                ]);
            }
            if ($slug === 'contacts') {
                $address = 'Московская область, г. Балашиха, мкр. Ольгино, ул. Жилгородок, 43А';
                $page_content = serialize_blocks([
                    $block('kaifin-contacts', [
                        'contacts_title' => 'Ждём вас в «Кайфыне»',
                        'contacts_text' => 'Все реквизиты, ссылки и карта в этом блоке доступны для изменения в редакторе страницы.',
                        'contact_items' => [
                            ['contact_label' => 'Адрес', 'contact_value' => $address, 'contact_link' => null],
                            ['contact_label' => 'Телефон', 'contact_value' => '8 495 522-67-68', 'contact_link' => ['title' => '8 495 522-67-68', 'url' => 'tel:84955226768', 'target' => '']],
                            ['contact_label' => 'Почта', 'contact_value' => 'info@kaifin.ru', 'contact_link' => ['title' => 'info@kaifin.ru', 'url' => 'mailto:info@kaifin.ru', 'target' => '']],
                            ['contact_label' => 'Часы работы', 'contact_value' => 'Вс–Чт: 12.00–00.00, Пт–Сб: 12.00–01.00', 'contact_link' => null],
                        ],
                        'contacts_map_url' => 'https://yandex.ru/map-widget/v1/?source=constructor&um=constructor%3Ab7f786a01a72a517626a0633c8e5a690f3676e01d6f5c1d276c98b7e9544a1fe',
                        'contacts_map_title' => 'Кайфын на карте',
                        'contacts_route_title' => 'Как добраться',
                        'contacts_route_text' => 'Ресторан находится по адресу: ' . $address,
                        'contacts_route_link' => ['title' => 'Построить маршрут', 'url' => 'https://yandex.ru/maps/?text=' . rawurlencode($address), 'target' => '_blank'],
                    ]),
                ]);
            }
            if ($slug === 'banquet') {
                $page_content = serialize_blocks([
                    $block('kaifin-section', ['section_title' => $spec['heading'], 'section_description' => 'Проведите свадьбу, юбилей, день рождения или корпоратив в отдельном банкетном зале. Поможем подобрать формат, меню и детали вашего события.', 'section_link' => ['title' => $spec['cta'], 'url' => '#banquet-request', 'target' => '']]),
                    $block('kaifin-gallery', ['gallery_title' => 'Банкетный зал', 'gallery_images' => $floor_galleries['banquet']]),
                    $block('kaifin-gallery', ['gallery_title' => 'Банкетное меню', 'gallery_images' => [$media['banquet_menu_one'], $media['banquet_menu_two']]]),
                    $block('kaifin-form', ['form_title' => 'Заявка на банкет', 'form_text' => 'Оставьте заявку на ваше событие', 'form_submit_label' => 'Оставить заявку', 'form_success_text' => 'Спасибо! Заявка отправлена.', 'form_error_text' => 'Не удалось отправить заявку. Повторите попытку или позвоните нам.', 'form_fields' => [
                        ['form_field_label' => 'Дата мероприятия', 'form_field_name' => 'date', 'form_field_placeholder' => '', 'form_field_type' => 'date', 'form_field_options' => '', 'form_field_required' => 1],
                        ['form_field_label' => 'Количество гостей', 'form_field_name' => 'guests', 'form_field_placeholder' => 'Например, 30', 'form_field_type' => 'number', 'form_field_options' => '', 'form_field_required' => 1],
                        ['form_field_label' => 'Формат', 'form_field_name' => 'format', 'form_field_placeholder' => 'Выберите формат', 'form_field_type' => 'select', 'form_field_options' => 'День рождения|Свадьба|Корпоратив|Другое событие', 'form_field_required' => 1],
                        ['form_field_label' => 'Ваше имя', 'form_field_name' => 'name', 'form_field_placeholder' => 'Как к вам обращаться', 'form_field_type' => 'text', 'form_field_options' => '', 'form_field_required' => 1],
                        ['form_field_label' => 'Телефон', 'form_field_name' => 'phone', 'form_field_placeholder' => '+7 999 000-00-00', 'form_field_type' => 'tel', 'form_field_options' => '', 'form_field_required' => 1],
                        ['form_field_label' => 'Комментарий', 'form_field_name' => 'comment', 'form_field_placeholder' => 'Пожелания к празднику', 'form_field_type' => 'textarea', 'form_field_options' => '', 'form_field_required' => 0],
                    ]]),
                ]);
            }
            if ($slug === 'loyalty') {
                $page_content = serialize_blocks([
                    $block('kaifin-section', ['section_title' => 'Программа лояльности', 'section_description' => 'Дарим 500 бонусов за регистрацию в программе лояльности.', 'section_link' => ['title' => 'Зарегистрироваться', 'url' => 'https://bti.xyz/wDEeWR', 'target' => '_blank']]),
                    $block('kaifin-gallery', ['gallery_title' => 'Уровни программы', 'gallery_images' => [$media['loyalty_program']]]),
                ]);
            }
            if ($slug === 'booking') {
                $page_content = serialize_blocks([
                    $block('kaifin-banner', ['banner_background' => $media['booking'], 'banner_eyebrow' => 'Бронирование', 'banner_title' => 'Ваш столик уже ждёт', 'banner_text' => 'Выберите удобное время в виджете онлайн-бронирования.', 'banner_primary_link' => ['title' => 'Бронь стола', 'url' => 'tel:84955226768', 'target' => ''], 'banner_secondary_link' => null]),
                    $block('kaifin-facts', ['facts_title' => 'Онлайн-бронирование', 'facts' => [['fact_value' => 'Через RestoPlace', 'fact_label' => 'Онлайн-бронирование доступно через RestoPlace.', 'fact_icon' => 0, 'fact_link' => null]]]),
                ]);
            }
            if ($slug === 'restaurant') {
                $page_content = serialize_blocks([
                    $block('kaifin-section', ['section_title' => 'Место для встреч и важных моментов', 'section_description' => 'Ресторан «Кайфын» расположен в микрорайоне Ольгино города Балашиха. К услугам гостей — уютные залы, большой банкетный зал, детская комната и бесплатная парковка.', 'section_link' => null]),
                    $block('kaifin-story', ['story_image' => $media['about'], 'story_title' => 'Кайфын — имя с историей', 'story_text' => 'Кайфын — один из древних городов Китая и бывшая императорская столица, тесно связанная с культурой эпохи Сун.\n\nОтсылка к Азии заложена не только в названии. В меню Кайфына встречаются два гастрономических направления — азиатская и европейская кухня.\n\nСегодня Кайфын — это место, которое объединяет разные форматы отдыха: ресторан, бар, кальяны, семейные встречи и большие события. Приятный интерьер, богатая барная карта, кальяны и внимательное обслуживание располагают к комфортному отдыху. Для встреч разного формата в Кайфыне есть два уютных зала: светлый зал «Аквариум» и темный барный зал. Также большой банкетный зал, детская комната и бесплатная парковка.', 'story_link' => ['title' => 'Посмотреть меню →', 'url' => home_url('/menu/'), 'target' => '']]),
                    $block('kaifin-banner', ['banner_background' => $media['kids'], 'banner_eyebrow' => 'Для семей', 'banner_title' => 'Детская комната', 'banner_text' => 'Для маленьких гостей в ресторане предусмотрена большая детская комната.', 'banner_primary_link' => ['title' => 'Бронь стола', 'url' => 'tel:84955226768', 'target' => ''], 'banner_secondary_link' => null]),
                    $block('kaifin-facts', ['facts_title' => '', 'facts' => [
                        ['fact_value' => '2 этажа с разной атмосферой на любой вкус', 'fact_label' => '', 'fact_icon' => 0, 'fact_link' => null],
                        ['fact_value' => 'От камерных встреч до больших событий', 'fact_label' => 'Банкетный зал вместимостью до 200 гостей', 'fact_icon' => 0, 'fact_link' => null],
                        ['fact_value' => 'Ждем вас по адресу:', 'fact_label' => 'г. Балашиха, микрорайон Ольгино, ул. Жилгородок, 43 А', 'fact_icon' => 0, 'fact_link' => null],
                    ]]),
                ]);
            }
            if ($slug === 'team') {
                $page_content = serialize_blocks([
                    $block('kaifin-section', ['section_title' => 'Команда «Кайфын»', 'section_description' => 'Люди, которые создают вкус, сервис и настроение ресторана.', 'section_link' => null]),
                    $block('kaifin-cards', ['cards_title' => 'Люди ресторана', 'cards' => [
                        ['card_image' => $media['team_chef'], 'card_title' => 'Павел Гранкин', 'card_text' => 'Бренд-шеф. Создаёт вкус, соединяя европейские и азиатские мотивы в одном меню.', 'card_link' => null],
                        ['card_image' => $media['team_service'], 'card_title' => 'Команда сервиса', 'card_text' => 'Делает так, чтобы в «Кайфыне» было легко, комфортно и хотелось возвращаться.', 'card_link' => null],
                        ['card_image' => $media['team_bar'], 'card_title' => 'Бар', 'card_text' => 'Отвечает за настроение — от знакомой классики до авторских сочетаний.', 'card_link' => null],
                        ['card_image' => $media['team_kitchen'], 'card_title' => 'Кухня', 'card_text' => 'За атмосферой, вкусом и ощущением «здесь хорошо» всегда стоят люди.', 'card_link' => null],
                    ]]),
                ]);
            }
            if ($slug === 'promotions') {
                $page_content = serialize_blocks([
                    $block('kaifin-section', ['section_title' => 'Акции ресторана', 'section_description' => 'Актуальные предложения, бонусы и специальные условия для гостей.', 'section_link' => null]),
                    $block('kaifin-cards', ['cards_title' => 'Специальные предложения', 'cards' => [
                        ['card_image' => 0, 'card_title' => 'Именинникам — скидка 20%', 'card_text' => 'В день рождения и в течение 5 дней после него на меню ресторана.', 'card_link' => ['title' => 'Забронировать', 'url' => home_url('/booking/'), 'target' => '']],
                        ['card_image' => 0, 'card_title' => '500 бонусов новым гостям', 'card_text' => 'Зарегистрируйтесь в программе лояльности и получите приветственные бонусы.', 'card_link' => ['title' => 'Зарегистрироваться', 'url' => 'https://bti.xyz/wDEeWR', 'target' => '_blank']],
                        ['card_image' => 0, 'card_title' => 'Скидка 20% на самовывоз', 'card_text' => 'Заказывайте любимые блюда с собой со скидкой 20%.', 'card_link' => ['title' => 'Перейти к доставке', 'url' => 'https://kaifin-delivery.ru/', 'target' => '_blank']],
                    ]]),
                ]);
            }
            if ($slug === 'hookahs') {
                $page_content = serialize_blocks([
                    $block('kaifin-section', ['section_title' => 'Паровые коктейли', 'section_description' => 'Выберите вкус, крепость и настроение вечера. Финальное кальянное меню добавим после передачи актуальной версии.', 'section_link' => null]),
                    $block('kaifin-cards', ['cards_title' => '', 'cards' => [
                        ['card_image' => 0, 'card_title' => 'Классика', 'card_text' => 'Фруктовые и ягодные сочетания', 'card_link' => null],
                        ['card_image' => 0, 'card_title' => 'Авторские миксы', 'card_text' => 'Неожиданные акценты и сезонные вкусы', 'card_link' => null],
                        ['card_image' => 0, 'card_title' => 'Без спешки', 'card_text' => 'Комфортная посадка и внимательный сервис', 'card_link' => null],
                    ]]),
                ]);
            }
            wp_insert_post([
                'ID' => $existing ? $existing->ID : 0,
                'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $spec['title'], 'post_name' => $slug, 'post_content' => $page_content,
            ]);
        }

        $banquet_parent = get_page_by_path('banquet');
        $floor_pages = [
            'first-floor' => [
                'title' => '1 этаж',
                'heading' => '1 этаж',
                'description' => 'Светлый зал «Аквариум» подойдёт для семейных праздников и уютных встреч, а тёмный зал с барной атмосферой — для компаний и отдыха, в том числе с кальяном.',
                'conditions' => ['При бронировании от 6 человек включается сервисный сбор 10% от суммы чека.', 'Свои напитки и еду приносить нельзя.'],
                'galleries' => [
                    ['title' => 'Панорамный зал «Аквариум»', 'images' => $floor_galleries['aquarium']],
                    ['title' => 'Бар', 'images' => $floor_galleries['bar']],
                ],
                'switch' => ['title' => 'Перейти на 2 этаж', 'url' => home_url('/banquet/second-floor/'), 'target' => ''],
                'hero' => $media['first_floor_hero'],
            ],
            'second-floor' => [
                'title' => '2 этаж — Банкетный зал',
                'heading' => '2 этаж — Банкетный зал',
                'description' => 'От свадеб и юбилеев до выпускных и корпоративов — отдельный банкетный зал для праздников большого масштаба. Зал рассчитан на 100–200 гостей.',
                'conditions' => ['Вместительность — до 200 человек.', 'Минимальная сумма заказа — 5 500 ₽ с человека.', 'Можно свой алкоголь и торт.'],
                'galleries' => [['title' => 'Банкетный зал', 'images' => $floor_galleries['banquet']]],
                'switch' => ['title' => 'Перейти на 1 этаж', 'url' => home_url('/banquet/first-floor/'), 'target' => ''],
                'hero' => $media['second_floor_hero'],
            ],
        ];
        foreach ($floor_pages as $slug => $floor) {
            $floor_blocks = [
                $block('kaifin-banner', ['banner_background' => $floor['hero'], 'banner_eyebrow' => 'Банкеты', 'banner_title' => $floor['heading'], 'banner_text' => $floor['description'], 'banner_primary_link' => ['title' => 'Забронировать дату', 'url' => home_url('/booking/'), 'target' => ''], 'banner_secondary_link' => ['title' => 'Все о банкетах', 'url' => home_url('/banquet/'), 'target' => '']]),
                $block('kaifin-cards', ['cards_title' => 'Условия', 'cards' => array_map(static fn(string $condition, int $index): array => ['card_image' => 0, 'card_title' => 'Условие ' . str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT), 'card_text' => $condition, 'card_link' => null], $floor['conditions'], array_keys($floor['conditions']))]),
            ];
            foreach ($floor['galleries'] as $gallery) {
                $floor_blocks[] = $block('kaifin-gallery', ['gallery_title' => $gallery['title'], 'gallery_images' => $gallery['images']]);
            }
            $floor_blocks[] = $block('kaifin-gallery', ['gallery_title' => 'Банкетное меню', 'gallery_images' => $floor_galleries['menu']]);
            $floor_blocks[] = $block('kaifin-documents', ['documents_title' => 'Банкетное меню', 'documents_description' => 'Откройте документ или замените его в настройках блока.', 'documents' => [['document_number' => '01', 'document_title' => 'Банкетное меню', 'document_file' => $menu_files['banquet'], 'document_button_label' => 'Открыть меню', 'document_link' => null]]]);
            $floor_blocks[] = $block('kaifin-cta', ['cta_title' => 'Забронировать дату', 'cta_text' => 'Оставьте заявку — команда ресторана свяжется с вами и поможет выбрать зал.', 'cta_link' => ['title' => 'Забронировать дату', 'url' => home_url('/booking/'), 'target' => ''], 'cta_background' => $media['hero']]);
            $floor_blocks[] = $block('kaifin-section', ['section_title' => '', 'section_description' => '', 'section_link' => $floor['switch']]);
            $existing = get_page_by_path('banquet/' . $slug);
            wp_insert_post([
                'ID' => $existing ? $existing->ID : 0,
                'post_type' => 'page',
                'post_status' => 'publish',
                'post_parent' => $banquet_parent ? $banquet_parent->ID : 0,
                'post_title' => $floor['title'],
                'post_name' => $slug,
                'post_content' => serialize_blocks($floor_blocks),
            ]);
        }

        update_field('field_wordmark', $media['wordmark'], 'option');
        update_field('field_phone', '+7 963 766-88-00', 'option');
        update_field('field_email', 'info@kaifin.ru', 'option');
        update_field('field_address', 'Московская область, г. Балашиха, мкр. Ольгино, ул. Жилгородок, 43А', 'option');
        update_field('field_hours', 'Вс–Чт: 12.00–00.00, Пт–Сб: 12.00–01.00', 'option');
        update_field('field_footer_address_title', 'Адрес', 'option');
        update_field('field_footer_contacts_title', 'Контакты', 'option');
        update_field('field_header_booking_link', ['title' => 'Забронировать', 'url' => 'tel:84955226768', 'target' => ''], 'option');
        update_field('field_loyalty_modal_enabled', 1, 'option');
        update_field('field_loyalty_modal_title', 'Дарим 500 БОНУСОВ', 'option');
        update_field('field_loyalty_modal_text', 'За регистрацию в программе лояльности.', 'option');
        update_field('field_loyalty_modal_link', ['title' => 'Зарегистрироваться', 'url' => 'https://bti.xyz/wDEeWR', 'target' => '_blank'], 'option');
        update_field('field_loyalty_modal_image', $media['hero'], 'option');
        update_field('field_socials', [[
            'social_title' => 'ВКонтакте',
            'social_link' => ['title' => 'ВКонтакте', 'url' => 'https://vk.ru/kaifin_rest', 'target' => '_blank'],
            'social_icon' => 0,
        ]], 'option');

        $menu_name = 'Основное меню';
        $menu = wp_get_nav_menu_object($menu_name);
        $menu_id = $menu ? $menu->term_id : wp_create_nav_menu($menu_name);
        if ($menu_id && !wp_get_nav_menu_items($menu_id)) {
            wp_update_nav_menu_item($menu_id, 0, ['menu-item-title' => 'Ресторан', 'menu-item-url' => home_url('/restaurant/'), 'menu-item-status' => 'publish']);
            wp_update_nav_menu_item($menu_id, 0, ['menu-item-title' => 'Меню', 'menu-item-url' => home_url('/menu/'), 'menu-item-status' => 'publish']);
            wp_update_nav_menu_item($menu_id, 0, ['menu-item-title' => 'Банкеты', 'menu-item-url' => home_url('/banquet/'), 'menu-item-status' => 'publish']);
            wp_update_nav_menu_item($menu_id, 0, ['menu-item-title' => 'Программа лояльности', 'menu-item-url' => home_url('/loyalty/'), 'menu-item-status' => 'publish']);
            wp_update_nav_menu_item($menu_id, 0, ['menu-item-title' => 'Контакты', 'menu-item-url' => home_url('/contacts/'), 'menu-item-status' => 'publish']);
        }
        $locations = get_theme_mod('nav_menu_locations', []);
        $locations['primary'] = $menu_id;
        $footer_menu = wp_get_nav_menu_object('Меню в футере');
        $footer_menu_id = $footer_menu ? $footer_menu->term_id : wp_create_nav_menu('Меню в футере');
        if ($footer_menu_id && !wp_get_nav_menu_items($footer_menu_id)) {
            wp_update_nav_menu_item($footer_menu_id, 0, ['menu-item-title' => 'Ресторан', 'menu-item-url' => home_url('/restaurant/'), 'menu-item-status' => 'publish']);
            wp_update_nav_menu_item($footer_menu_id, 0, ['menu-item-title' => 'Банкеты', 'menu-item-url' => home_url('/banquet/'), 'menu-item-status' => 'publish']);
            wp_update_nav_menu_item($footer_menu_id, 0, ['menu-item-title' => 'Контакты', 'menu-item-url' => home_url('/contacts/'), 'menu-item-status' => 'publish']);
            wp_update_nav_menu_item($footer_menu_id, 0, ['menu-item-title' => 'Политика конфиденциальности', 'menu-item-url' => home_url('/privacy/'), 'menu-item-status' => 'publish']);
        }
        $locations['footer'] = $footer_menu_id;
        set_theme_mod('nav_menu_locations', $locations);
        WP_CLI::success('Стартовая страница Kaifin создана и доступна в Gutenberg.');
    });
}
