<?php
/**
 * Поля таксономии «Категории услуг» (service_category): контент блоков страницы-хаба.
 *
 * Механика перенесена из RelocateWorld/themeStandart и адаптирована под koritan:
 *  - блоки темы tolstenko/* (атрибуты block_{slug}_{field}, дефолты tolstenko_get_block_defaults());
 *  - хук service_category_edit_form_fields — табы блоков, реально присутствующих на странице /services/;
 *  - сохранение переопределений в терм-мету _tolstenko_sc_blocks;
 *  - фронт: tolstenko_sc_get_block_attribute_overrides() подмешивает терм-мету в атрибуты блока
 *    в tolstenko_render_theme_block();
 *  - описание хаба (стандартное поле «Описание» с безопасным HTML) выводится перед FAQ.
 *
 * @package tolstenko-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'TOLSTENKO_SC_BLOCKS_META' ) ) {
	define( 'TOLSTENKO_SC_BLOCKS_META', '_tolstenko_sc_blocks' );
}
if ( ! defined( 'TOLSTENKO_SC_CARD_META' ) ) {
	define( 'TOLSTENKO_SC_CARD_META', '_tolstenko_sc_service_card' );
}

/**
 * Человекочитаемые подписи частых ключей полей (для авто-конфига).
 *
 * @param string $key Ключ поля.
 * @return string
 */
function tolstenko_sc_blocks_field_label( $key ) {
	$labels = array(
		'title'            => 'Заголовок (HTML)',
		'name'             => 'Имя',
		'text'             => 'Текст (HTML)',
		'subtitle'         => 'Подзаголовок (HTML)',
		'btn_text'         => 'Текст кнопки',
		'btn_url'          => 'Ссылка кнопки',
		'message'          => 'Текст (HTML)',
		'position'         => 'Должность',
		'phone'            => 'Телефон',
		'description'      => 'Описание (HTML)',
		'form_title'       => 'Заголовок формы',
		'form_text'        => 'Текст формы (HTML)',
		'telegram_url'     => 'Ссылка Telegram',
		'whatsapp_url'     => 'Ссылка WhatsApp',
		'vk_url'           => 'Ссылка ВКонтакте',
		'consult_url'      => 'Ссылка кнопки «Консультация»',
		'btn_tel_text'     => 'Текст кнопки «Позвонить»',
		'btn_messenger_text' => 'Текст кнопки мессенджера',
		'btn_messenger_url'  => 'Ссылка кнопки мессенджера',
		'contacts_label'   => 'Подпись контактов',
		'links_label'      => 'Подпись ссылок',
		'foto_text'        => 'Подпись к фото',
		'award'            => 'Награда (HTML)',
	);
	if ( isset( $labels[ $key ] ) ) {
		return $labels[ $key ];
	}
	$readable = str_replace( '_', ' ', $key );
	return function_exists( 'mb_strtoupper' ) ? mb_strtoupper( mb_substr( $readable, 0, 1 ) ) . mb_substr( $readable, 1 ) : ucfirst( $readable );
}

/**
 * Конфиг блоков: slug блока tolstenko/* → заголовок таба + поля.
 * Ключи полей совпадают с суффиксом атрибута блока: block_{slug_underscore}_{key}.
 *
 * Типы полей: text / textarea / url / image (ID вложения) / rows (повторитель).
 * main-hero и seo-section остаются в своих админ-панелях (inc/service-category-admin-hero-fields.php,
 * inc/service-category-admin-seo-fields.php) и здесь не дублируются.
 *
 * @return array<string, array{title:string, fields:array}>
 */
function tolstenko_sc_blocks_config() {
	$text_row = array(
		'text' => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
	);

	return array(
		'free-audit'               => array(
			'title'  => __( 'Бесплатный аудит', 'tolstenko-theme' ),
			'fields' => array(
				'items'    => array( 'type' => 'rows', 'label' => 'Пункты списка', 'subfields' => $text_row ),
				'btn_text' => array( 'type' => 'text', 'label' => 'Текст кнопки' ),
				'btn_url'  => array( 'type' => 'url', 'label' => 'Ссылка кнопки' ),
			),
		),
		'service-section-tile'     => array(
			'title'  => __( 'Услуги (плитка)', 'tolstenko-theme' ),
			'fields' => array(
				'subtitle' => array( 'type' => 'text', 'label' => 'Подзаголовок (HTML)' ),
				'title'    => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'text'     => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
			),
		),
		'consultation-tel'         => array(
			'title'  => __( 'Консультация телефон', 'tolstenko-theme' ),
			'fields' => array(
				'title'                => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'message'              => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
				'position'             => array( 'type' => 'text', 'label' => 'Должность/подпись' ),
				'phone'                => array( 'type' => 'text', 'label' => 'Телефон' ),
				'btn_tel_text'         => array( 'type' => 'text', 'label' => 'Текст кнопки «Позвонить»' ),
				'btn_messenger_text'   => array( 'type' => 'text', 'label' => 'Текст кнопки мессенджера' ),
				'btn_messenger_url'    => array( 'type' => 'url', 'label' => 'Ссылка кнопки мессенджера' ),
				'image'                => array( 'type' => 'image', 'label' => 'Изображение' ),
			),
		),
		'one-team'                 => array(
			'title'  => __( 'Одна команда', 'tolstenko-theme' ),
			'fields' => array(
				'title'    => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'btn_text' => array( 'type' => 'text', 'label' => 'Текст кнопки' ),
				'btn_url'  => array( 'type' => 'url', 'label' => 'Ссылка кнопки' ),
				'items'    => array(
					'type'      => 'rows',
					'label'     => 'Показатели',
					'subfields' => array(
						'value' => array( 'type' => 'text', 'label' => 'Число' ),
						'text'  => array( 'type' => 'textarea', 'label' => 'Подпись (HTML)' ),
					),
				),
			),
		),
		'different-experiences'    => array(
			'title'  => __( 'Разный опыт', 'tolstenko-theme' ),
			'fields' => array(
				'title'      => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'text'       => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
				'items'      => array( 'type' => 'rows', 'label' => 'Пункты', 'subfields' => $text_row ),
				'tg_text'    => array( 'type' => 'text', 'label' => 'Текст кнопки Telegram' ),
				'tg_url'     => array( 'type' => 'url', 'label' => 'Ссылка Telegram' ),
				'modal_text' => array( 'type' => 'text', 'label' => 'Текст кнопки заявки' ),
				'modal_url'  => array( 'type' => 'url', 'label' => 'Ссылка кнопки заявки' ),
			),
		),
		'case-section'             => array(
			'title'  => __( 'Кейсы', 'tolstenko-theme' ),
			'fields' => array(
				'subtitle' => array( 'type' => 'text', 'label' => 'Подзаголовок (HTML)' ),
				'title'    => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'text'     => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
			),
		),
		'three-steps'              => array(
			'title'  => __( 'Три шага', 'tolstenko-theme' ),
			'fields' => array(
				'title' => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'text'  => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
				'items' => array( 'type' => 'rows', 'label' => 'Шаги', 'subfields' => $text_row ),
			),
		),
		'author'                   => array(
			'title'  => __( 'Автор', 'tolstenko-theme' ),
			'fields' => array(
				'name'            => array( 'type' => 'text', 'label' => 'Имя' ),
				'photo'           => array( 'type' => 'image', 'label' => 'Фото' ),
				'btn_text'        => array( 'type' => 'text', 'label' => 'Текст кнопки' ),
				'btn_url'         => array( 'type' => 'url', 'label' => 'Ссылка кнопки' ),
				'list'            => array( 'type' => 'rows', 'label' => 'Список', 'subfields' => $text_row ),
				'items'           => array(
					'type'      => 'rows',
					'label'     => 'Показатели',
					'subfields' => array(
						'value' => array( 'type' => 'text', 'label' => 'Число' ),
						'text'  => array( 'type' => 'textarea', 'label' => 'Подпись (HTML)' ),
					),
				),
				'links_label'     => array( 'type' => 'text', 'label' => 'Подпись ссылок' ),
				'links'           => array(
					'type'      => 'rows',
					'label'     => 'Ссылки',
					'subfields' => array(
						'title' => array( 'type' => 'text', 'label' => 'Название' ),
						'url'   => array( 'type' => 'url', 'label' => 'Ссылка' ),
						'icon'  => array( 'type' => 'image', 'label' => 'Иконка' ),
					),
				),
				'subtitle'        => array( 'type' => 'text', 'label' => 'Подзаголовок (HTML)' ),
				'text'            => array( 'type' => 'textarea', 'label' => 'Текст нижнего блока (HTML)' ),
				'sublist'         => array( 'type' => 'rows', 'label' => 'Пункты нижнего блока', 'subfields' => $text_row ),
				'btn_more_text'   => array( 'type' => 'text', 'label' => 'Текст кнопки «Подробнее»' ),
				'btn_more_url'    => array( 'type' => 'url', 'label' => 'Ссылка кнопки «Подробнее»' ),
				'award'           => array( 'type' => 'textarea', 'label' => 'Награда (HTML)' ),
				'award_image'     => array( 'type' => 'image', 'label' => 'Изображение награды' ),
				'right_image'     => array( 'type' => 'image', 'label' => 'Изображение справа' ),
				'speeches'        => array(
					'type'      => 'rows',
					'label'     => 'Выступления',
					'subfields' => array(
						'image' => array( 'type' => 'image', 'label' => 'Изображение' ),
						'text'  => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
					),
				),
				'btn_invite_text' => array( 'type' => 'text', 'label' => 'Текст кнопки приглашения' ),
				'btn_invite_url'  => array( 'type' => 'url', 'label' => 'Ссылка кнопки приглашения' ),
			),
		),
		'team-cards'               => array(
			'title'  => __( 'Команда', 'tolstenko-theme' ),
			'fields' => array(
				'subtitle' => array( 'type' => 'text', 'label' => 'Подзаголовок (HTML)' ),
				'title'    => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'text'     => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
				'items'    => array(
					'type'      => 'rows',
					'label'     => 'Сотрудники',
					'subfields' => array(
						'name'     => array( 'type' => 'text', 'label' => 'Имя' ),
						'position' => array( 'type' => 'text', 'label' => 'Должность' ),
						'exp'      => array( 'type' => 'text', 'label' => 'Опыт' ),
						'text'     => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
						'btn_text' => array( 'type' => 'text', 'label' => 'Текст кнопки' ),
						'btn_url'  => array( 'type' => 'url', 'label' => 'Ссылка кнопки' ),
						'image'    => array( 'type' => 'image', 'label' => 'Фото' ),
					),
				),
			),
		),
		'certificates'             => array(
			'title'  => __( 'Сертификаты', 'tolstenko-theme' ),
			'fields' => array(
				'subtitle' => array( 'type' => 'text', 'label' => 'Подзаголовок (HTML)' ),
				'title'    => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'text'     => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
				'items'    => array(
					'type'      => 'rows',
					'label'     => 'Сертификаты',
					'subfields' => array(
						'image' => array( 'type' => 'image', 'label' => 'Изображение' ),
						'title' => array( 'type' => 'text', 'label' => 'Название' ),
					),
				),
			),
		),
		'consultation-whatsapp'    => array(
			'title'  => __( 'Забронируйте место', 'tolstenko-theme' ),
			'fields' => array(
				'title'    => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'text'     => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
				'btn_text' => array( 'type' => 'text', 'label' => 'Текст кнопки' ),
				'btn_url'  => array( 'type' => 'url', 'label' => 'Ссылка кнопки' ),
			),
		),
		'faq'                      => array(
			'title'  => __( 'FAQ', 'tolstenko-theme' ),
			'fields' => array(
				'subtitle'      => array( 'type' => 'text', 'label' => 'Подзаголовок (HTML)' ),
				'title'         => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'text'          => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
				'form_title'    => array( 'type' => 'text', 'label' => 'Заголовок формы' ),
				'form_text'     => array( 'type' => 'textarea', 'label' => 'Текст формы (HTML)' ),
				'foto'          => array( 'type' => 'image', 'label' => 'Фото' ),
				'foto_text'     => array( 'type' => 'text', 'label' => 'Подпись к фото' ),
				'phone'         => array( 'type' => 'text', 'label' => 'Телефон' ),
				'telegram_url'  => array( 'type' => 'url', 'label' => 'Ссылка Telegram' ),
				'items'         => array(
					'type'      => 'rows',
					'label'     => 'Вопросы и ответы',
					'subfields' => array(
						'title'    => array( 'type' => 'text', 'label' => 'Вопрос' ),
						'redactor' => array( 'type' => 'textarea', 'label' => 'Ответ (HTML)' ),
					),
				),
			),
		),
		'consultation-free'        => array(
			'title'  => __( 'Бесплатная консультация', 'tolstenko-theme' ),
			'fields' => array(
				'title'          => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'text'           => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
				'subtitle'       => array( 'type' => 'text', 'label' => 'Подзаголовок (HTML)' ),
				'contacts_label' => array( 'type' => 'text', 'label' => 'Подпись контактов' ),
				'phone'          => array( 'type' => 'text', 'label' => 'Телефон' ),
				'telegram_url'   => array( 'type' => 'url', 'label' => 'Ссылка Telegram' ),
				'whatsapp_url'   => array( 'type' => 'url', 'label' => 'Ссылка WhatsApp' ),
				'vk_url'         => array( 'type' => 'url', 'label' => 'Ссылка ВКонтакте' ),
				'image'          => array( 'type' => 'image', 'label' => 'Изображение' ),
			),
		),
		'service-section'          => array(
			'title'  => __( 'Слайдер услуг (фильтры)', 'tolstenko-theme' ),
			'fields' => array(
				'subtitle' => array( 'type' => 'text', 'label' => 'Подзаголовок (HTML)' ),
				'title'    => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'text'     => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
			),
		),
		'service-section-simple'   => array(
			'title'  => __( 'Слайдер услуг', 'tolstenko-theme' ),
			'fields' => array(
				'subtitle' => array( 'type' => 'text', 'label' => 'Подзаголовок (HTML)' ),
				'title'    => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'text'     => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
			),
		),
		'reviews'                  => array(
			'title'  => __( 'Отзывы', 'tolstenko-theme' ),
			'fields' => array(
				'subtitle' => array( 'type' => 'text', 'label' => 'Подзаголовок (HTML)' ),
				'title'    => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'text'     => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
			),
		),
		'partners'                 => array(
			'title'  => __( 'Партнёры', 'tolstenko-theme' ),
			'fields' => array(
				'subtitle' => array( 'type' => 'text', 'label' => 'Подзаголовок (HTML)' ),
				'title'    => array( 'type' => 'textarea', 'label' => 'Заголовок (HTML)' ),
				'text'     => array( 'type' => 'textarea', 'label' => 'Текст (HTML)' ),
			),
		),
	);
}

/**
 * Авто-конфиг для блока tolstenko/*, которого нет в ручном конфиге
 * (только строковые атрибуты, без служебных/булевых).
 *
 * @param string $slug Слаг блока.
 * @return array{title:string, fields:array}|null
 */
function tolstenko_sc_auto_block_config( $slug ) {
	$attrs = function_exists( 'tolstenko_get_theme_block_attributes' ) ? tolstenko_get_theme_block_attributes() : array();
	if ( empty( $attrs[ $slug ] ) || ! is_array( $attrs[ $slug ] ) ) {
		return null;
	}

	$prefix = 'block_' . str_replace( '-', '_', $slug ) . '_';
	$skip   = array( 'title_tag', 'name_tag', 'color', 'color_hover', 'show_promo', 'show_bottom', 'posts_per_page', 'ids', 'show_items' );
	$fields = array();

	foreach ( $attrs[ $slug ] as $attr_key => $def ) {
		if ( strpos( (string) $attr_key, $prefix ) !== 0 ) {
			continue;
		}
		$field = substr( (string) $attr_key, strlen( $prefix ) );
		if ( in_array( $field, $skip, true ) ) {
			continue;
		}
		$type = isset( $def['type'] ) ? (string) $def['type'] : 'string';
		if ( 'string' !== $type ) {
			continue;
		}
		$is_textarea = in_array( $field, array( 'title', 'text', 'subtitle', 'message', 'description', 'form_text', 'promo_text', 'foto_text' ), true );
		$fields[ $field ] = array(
			'type'  => $is_textarea ? 'textarea' : 'text',
			'label' => tolstenko_sc_blocks_field_label( $field ),
		);
	}

	if ( empty( $fields ) ) {
		return null;
	}

	return array(
		'title'  => ucfirst( str_replace( '-', ' ', $slug ) ),
		'fields' => $fields,
	);
}

/**
 * Слаги блоков tolstenko/*, реально присутствующие в контенте страницы «Услуги»
 * (её контент рендерится на странице категории услуг). Вложенные блоки учитываются.
 *
 * @return string[]
 */
function tolstenko_sc_get_service_page_block_slugs() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}

	$slugs   = array();
	$page_id = function_exists( 'tolstenko_get_service_page_id' ) ? (int) tolstenko_get_service_page_id() : 0;
	if ( ! $page_id ) {
		$page = get_page_by_path( 'services' );
		if ( $page instanceof WP_Post ) {
			$page_id = (int) $page->ID;
		}
	}
	$post = $page_id ? get_post( $page_id ) : null;
	if ( ! $post instanceof WP_Post ) {
		$cache = array();
		return $cache;
	}

	$walk = static function ( $blocks ) use ( &$walk, &$slugs ) {
		foreach ( $blocks as $block ) {
			$name = isset( $block['blockName'] ) ? (string) $block['blockName'] : '';
			if ( 0 === strpos( $name, 'tolstenko/' ) ) {
				$slugs[] = substr( $name, strlen( 'tolstenko/' ) );
			}
			if ( ! empty( $block['innerBlocks'] ) && is_array( $block['innerBlocks'] ) ) {
				$walk( $block['innerBlocks'] );
			}
		}
	};

	$walk( parse_blocks( $post->post_content ) );
	$cache = array_values( array_unique( $slugs ) );
	return $cache;
}

/**
 * Конфиг блоков для админки термина: только блоки, присутствующие на странице /services/
 * (главный баннер и SEO продвижение — отдельные панели).
 *
 * @return array<string, array{title:string, fields:array}>
 */
function tolstenko_sc_get_admin_block_config() {
	$config    = tolstenko_sc_blocks_config();
	$available = tolstenko_sc_get_service_page_block_slugs();
	$handled   = array( 'main-hero', 'seo-section' );

	if ( ! empty( $available ) ) {
		$out = array();
		foreach ( $available as $slug ) {
			if ( in_array( $slug, $handled, true ) ) {
				continue;
			}
			if ( isset( $config[ $slug ] ) ) {
				$out[ $slug ] = $config[ $slug ];
			} else {
				$auto = tolstenko_sc_auto_block_config( $slug );
				if ( $auto ) {
					$out[ $slug ] = $auto;
				}
			}
		}
		$config = $out;
	} else {
		foreach ( $handled as $slug ) {
			unset( $config[ $slug ] );
		}
	}

	$registry = class_exists( 'WP_Block_Type_Registry' ) ? WP_Block_Type_Registry::get_instance() : null;
	if ( $registry ) {
		foreach ( array_keys( $config ) as $slug ) {
			$block_type = $registry->get_registered( 'tolstenko/' . $slug );
			if ( $block_type && ! empty( $block_type->title ) ) {
				$config[ $slug ]['title'] = (string) $block_type->title;
			}
		}
	}

	return $config;
}

/**
 * Нормализация сохранённых данных блока (совместимость со старыми ключами FAQ).
 *
 * @param string $slug   Слаг блока.
 * @param mixed  $data   Сохранённый массив.
 * @return array
 */
function tolstenko_sc_normalize_block_saved( $slug, $data ) {
	if ( ! is_array( $data ) ) {
		return array();
	}
	if ( 'faq' === $slug && ! empty( $data['items'] ) && is_array( $data['items'] ) ) {
		foreach ( $data['items'] as $idx => $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			if ( ! isset( $row['title'] ) && isset( $row['quest'] ) ) {
				$row['title'] = $row['quest'];
			} elseif ( ! isset( $row['title'] ) && isset( $row['question'] ) ) {
				$row['title'] = $row['question'];
			}
			if ( ! isset( $row['redactor'] ) && isset( $row['unswer'] ) ) {
				$row['redactor'] = $row['unswer'];
			} elseif ( ! isset( $row['redactor'] ) && isset( $row['answer'] ) ) {
				$row['redactor'] = $row['answer'];
			}
			unset( $row['quest'], $row['question'], $row['unswer'], $row['answer'] );
			$data['items'][ $idx ] = $row;
		}
	}
	return $data;
}

/**
 * Рендер всех generic-полей одного блока в админке.
 *
 * @param string $slug   Слаг блока.
 * @param array  $fields Поля конфига.
 * @param array  $values Сохранённые значения.
 * @return void
 */
function tolstenko_sc_render_block_fields( $slug, $fields, $values ) {
	foreach ( $fields as $key => $field ) {
		$value = isset( $values[ $key ] ) ? $values[ $key ] : '';
		$name  = 'tolstenko_sc_blocks[' . $slug . '][' . $key . ']';
		$id    = 'tolstenko-sc-' . $slug . '-' . $key;

		echo '<div class="tolstenko-sc-field">';
		if ( 'rows' === $field['type'] ) {
			echo '<label><strong>' . esc_html( $field['label'] ) . '</strong></label>';
			echo '<div class="tolstenko-sc-rows" data-rows="' . esc_attr( $key ) . '">';
			echo '<div class="tolstenko-sc-rows-list">';
			$rows = is_array( $value ) ? array_values( $value ) : array();
			foreach ( $rows as $ri => $row ) {
				tolstenko_sc_render_row( $slug, $key, (string) $ri, $field['subfields'], is_array( $row ) ? $row : array() );
			}
			echo '</div>';
			echo '<template class="tolstenko-sc-row-template">';
			tolstenko_sc_render_row( $slug, $key, '__i__', $field['subfields'], array() );
			echo '</template>';
			echo '<p><button type="button" class="button tolstenko-sc-rows-add">' . esc_html__( 'Добавить', 'tolstenko-theme' ) . '</button></p>';
			echo '</div>';
		} else {
			echo '<label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $field['label'] ) . '</strong></label>';
			if ( 'textarea' === $field['type'] ) {
				echo '<textarea name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" rows="4">' . esc_textarea( (string) $value ) . '</textarea>';
			} elseif ( 'image' === $field['type'] ) {
				$image_id  = (int) $value;
				$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : '';
				echo '<input type="hidden" name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" value="' . (int) $image_id . '">';
				echo '<p><button type="button" class="button tolstenko-sc-pick" data-input="' . esc_attr( $id ) . '" data-preview="' . esc_attr( $id ) . '-preview">' . esc_html__( 'Выбрать изображение', 'tolstenko-theme' ) . '</button></p>';
				echo '<div id="' . esc_attr( $id ) . '-preview">' . ( $image_url ? '<img src="' . esc_url( $image_url ) . '" alt="">' : '' ) . '</div>';
			} else {
				echo '<input type="text" name="' . esc_attr( $name ) . '" id="' . esc_attr( $id ) . '" value="' . esc_attr( (string) $value ) . '">';
			}
		}
		echo '</div>';
	}
}

/**
 * Рендер одной строки повторителя.
 *
 * @param string $slug      Слаг блока.
 * @param string $key       Ключ поля.
 * @param string $index     Индекс строки.
 * @param array  $subfields Сабполя.
 * @param array  $row       Значения.
 * @return void
 */
function tolstenko_sc_render_row( $slug, $key, $index, $subfields, $row ) {
	echo '<div class="tolstenko-sc-row">';
	echo '<div class="tolstenko-sc-row-head"><strong>' . esc_html__( 'Пункт', 'tolstenko-theme' ) . '</strong><button type="button" class="tolstenko-sc-row-remove">' . esc_html__( 'Удалить', 'tolstenko-theme' ) . '</button></div>';
	foreach ( $subfields as $sub_key => $sub ) {
		$sub_value = isset( $row[ $sub_key ] ) ? $row[ $sub_key ] : '';
		$sub_name  = 'tolstenko_sc_blocks[' . $slug . '][' . $key . '][' . $index . '][' . $sub_key . ']';
		$sub_id    = 'tolstenko-sc-' . $slug . '-' . $key . '-' . $index . '-' . $sub_key;
		echo '<div class="tolstenko-sc-sub">';
		echo '<label for="' . esc_attr( $sub_id ) . '">' . esc_html( $sub['label'] ) . '</label>';
		if ( 'textarea' === $sub['type'] ) {
			echo '<textarea name="' . esc_attr( $sub_name ) . '" id="' . esc_attr( $sub_id ) . '" rows="3">' . esc_textarea( (string) $sub_value ) . '</textarea>';
		} elseif ( 'image' === $sub['type'] ) {
			$image_id  = (int) $sub_value;
			$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : '';
			echo '<input type="hidden" name="' . esc_attr( $sub_name ) . '" id="' . esc_attr( $sub_id ) . '" value="' . (int) $image_id . '">';
			echo '<p><button type="button" class="button tolstenko-sc-pick" data-input="' . esc_attr( $sub_id ) . '" data-preview="' . esc_attr( $sub_id ) . '-preview">' . esc_html__( 'Выбрать', 'tolstenko-theme' ) . '</button></p>';
			echo '<div id="' . esc_attr( $sub_id ) . '-preview">' . ( $image_url ? '<img src="' . esc_url( $image_url ) . '" alt="">' : '' ) . '</div>';
		} else {
			echo '<input type="text" name="' . esc_attr( $sub_name ) . '" id="' . esc_attr( $sub_id ) . '" value="' . esc_attr( (string) $sub_value ) . '">';
		}
		echo '</div>';
	}
	echo '</div>';
}

/**
 * Рендер одной панели generic-блока на странице редактирования термина.
 *
 * @param string  $slug  Слаг блока.
 * @param array   $block Конфиг блока.
 * @param WP_Term $term  Термин.
 * @return void
 */
function tolstenko_sc_render_admin_block_panel( $slug, $block, $term ) {
	$saved = get_term_meta( $term->term_id, TOLSTENKO_SC_BLOCKS_META, true );
	$saved = is_array( $saved ) ? $saved : array();
	$raw   = isset( $saved[ $slug ] ) && is_array( $saved[ $slug ] ) ? $saved[ $slug ] : array();
	$values = tolstenko_sc_normalize_block_saved( $slug, $raw );

	echo '<div class="tolstenko-sc-panel" data-panel="' . esc_attr( $slug ) . '">';
	echo '<input type="hidden" name="tolstenko_sc_present_blocks[]" value="' . esc_attr( $slug ) . '">';
	echo '<p class="description" style="margin-bottom:10px;">' . esc_html__( 'Заполненные поля переопределяют этот блок только на странице данной категории. Пустые поля оставляют значения страницы «Услуги» / дефолты сайта.', 'tolstenko-theme' ) . '</p>';
	tolstenko_sc_render_block_fields( $slug, $block['fields'], $values );
	echo '</div>';
}

/**
 * Рендер полей «Карточка рубрики» (для слайдера рубрик услуг).
 *
 * @param WP_Term $term Термин.
 * @return void
 */
function tolstenko_sc_admin_print_card_fields( $term ) {
	$card_meta    = get_term_meta( $term->term_id, TOLSTENKO_SC_CARD_META, true );
	$card_meta    = is_array( $card_meta ) ? $card_meta : array();
	$card_img_id  = isset( $card_meta['image'] ) ? (int) $card_meta['image'] : 0;
	$card_img_url = $card_img_id ? wp_get_attachment_image_url( $card_img_id, 'medium' ) : '';
	$card_price   = isset( $card_meta['price'] ) ? (string) $card_meta['price'] : '';
	$card_has_prefix = array_key_exists( 'price_prefix', $card_meta );
	$card_prefix     = $card_has_prefix ? (string) $card_meta['price_prefix'] : '';
	?>
	<tr class="form-field">
		<th scope="row"><label><?php esc_html_e( 'Карточка рубрики', 'tolstenko-theme' ); ?></label></th>
		<td>
			<div class="tolstenko-sc-wrap">
				<div class="tolstenko-sc-panel is-active" style="display:block;">
					<div class="tolstenko-sc-field">
						<label><strong><?php esc_html_e( 'Изображение', 'tolstenko-theme' ); ?></strong></label>
						<input type="hidden" id="tolstenko-sc-card-image" name="tolstenko_sc_card[image]" value="<?php echo (int) $card_img_id; ?>">
						<p><button type="button" class="button tolstenko-sc-pick" data-input="tolstenko-sc-card-image" data-preview="tolstenko-sc-card-image-preview"><?php esc_html_e( 'Выбрать изображение', 'tolstenko-theme' ); ?></button></p>
						<div id="tolstenko-sc-card-image-preview"><?php if ( $card_img_url ) : ?><img src="<?php echo esc_url( $card_img_url ); ?>" alt=""><?php endif; ?></div>
					</div>
					<div class="tolstenko-sc-field">
						<label for="tolstenko-sc-card-text"><strong><?php esc_html_e( 'Текст на карточке', 'tolstenko-theme' ); ?></strong></label>
						<textarea id="tolstenko-sc-card-text" name="tolstenko_sc_card[text]" rows="3"><?php echo esc_textarea( (string) ( $card_meta['text'] ?? '' ) ); ?></textarea>
					</div>
					<div class="tolstenko-sc-field">
						<label for="tolstenko-sc-card-price"><strong><?php esc_html_e( 'Выделенная цена', 'tolstenko-theme' ); ?></strong></label>
						<input type="text" id="tolstenko-sc-card-price" name="tolstenko_sc_card[price]" value="<?php echo esc_attr( $card_price ); ?>" placeholder="12 000 ₽">
					</div>
					<div class="tolstenko-sc-field">
						<label for="tolstenko-sc-card-price-prefix"><strong><?php esc_html_e( 'Текст до выделения', 'tolstenko-theme' ); ?></strong></label>
						<input type="text" id="tolstenko-sc-card-price-prefix" name="tolstenko_sc_card[price_prefix]" value="<?php echo esc_attr( $card_prefix ); ?>" placeholder="от">
						<p class="description"><?php esc_html_e( 'Например «от». Оставьте пустым, чтобы не выводить текст перед ценой.', 'tolstenko-theme' ); ?></p>
					</div>
					<div class="tolstenko-sc-field">
						<label for="tolstenko-sc-card-consult-url"><strong><?php esc_html_e( 'Ссылка кнопки «Консультация»', 'tolstenko-theme' ); ?></strong></label>
						<input type="text" id="tolstenko-sc-card-consult-url" name="tolstenko_sc_card[consult_url]" value="<?php echo esc_attr( (string) ( $card_meta['consult_url'] ?? '' ) ); ?>" placeholder="#modal">
					</div>
				</div>
			</div>
		</td>
	</tr>
	<?php
}

/**
 * Санитизация одного значения поля блока.
 *
 * @param array $field Описание поля.
 * @param mixed $raw   Сырое значение.
 * @return mixed
 */
function tolstenko_sc_sanitize_field_value( $field, $raw ) {
	$type = isset( $field['type'] ) ? (string) $field['type'] : 'text';
	if ( 'image' === $type ) {
		return (int) $raw;
	}
	if ( 'url' === $type ) {
		$url = trim( (string) $raw );
		return '' === $url ? '' : esc_url_raw( $url );
	}
	if ( 'text' === $type || 'textarea' === $type ) {
		return function_exists( 'tolstenko_kses_html' ) ? tolstenko_kses_html( $raw ) : wp_kses_post( (string) $raw );
	}
	return sanitize_text_field( (string) $raw );
}

/**
 * Сохранение переопределений блоков и карточки рубрики.
 *
 * @param int $term_id ID термина.
 * @return void
 */
function tolstenko_sc_admin_save_blocks_meta( $term_id ) {
	$term_id = (int) $term_id;
	if ( ! $term_id ) {
		return;
	}

	$raw      = isset( $_POST['tolstenko_sc_blocks'] ) && is_array( $_POST['tolstenko_sc_blocks'] ) ? wp_unslash( $_POST['tolstenko_sc_blocks'] ) : array();
	$existing = get_term_meta( $term_id, TOLSTENKO_SC_BLOCKS_META, true );
	$out      = is_array( $existing ) ? $existing : array();

	$config = tolstenko_sc_blocks_config();

	if ( isset( $_POST['tolstenko_sc_present_blocks'] ) && is_array( $_POST['tolstenko_sc_present_blocks'] ) ) {
		$present_slugs = array_values( array_filter( array_map( 'sanitize_key', wp_unslash( $_POST['tolstenko_sc_present_blocks'] ) ) ) );
	} else {
		$present_slugs = array_keys( $config );
	}
	if ( empty( $present_slugs ) && ! empty( $raw ) && is_array( $raw ) ) {
		$present_slugs = array_map( 'sanitize_key', array_keys( $raw ) );
	}

	foreach ( $present_slugs as $slug ) {
		if ( in_array( $slug, array( 'main-hero', 'seo-section' ), true ) ) {
			continue;
		}
		$block = isset( $config[ $slug ] ) ? $config[ $slug ] : tolstenko_sc_auto_block_config( $slug );
		if ( ! $block || empty( $block['fields'] ) ) {
			continue;
		}

		$values    = isset( $raw[ $slug ] ) && is_array( $raw[ $slug ] ) ? $raw[ $slug ] : array();
		$block_out = array();

		foreach ( $block['fields'] as $key => $field ) {
			if ( 'rows' === $field['type'] ) {
				$rows_raw = isset( $values[ $key ] ) && is_array( $values[ $key ] ) ? $values[ $key ] : array();
				$rows_out = array();
				foreach ( $rows_raw as $row ) {
					if ( ! is_array( $row ) ) {
						continue;
					}
					$row_out = array();
					$has_any = false;
					foreach ( $field['subfields'] as $sub_key => $sub ) {
						$sub_raw = isset( $row[ $sub_key ] ) ? $row[ $sub_key ] : '';
						$val     = tolstenko_sc_sanitize_field_value( $sub, $sub_raw );
						$row_out[ $sub_key ] = $val;
						if ( 'image' === $sub['type'] ) {
							if ( (int) $val > 0 ) {
								$has_any = true;
							}
						} elseif ( trim( wp_strip_all_tags( (string) $val ) ) !== '' ) {
							$has_any = true;
						}
					}
					if ( $has_any ) {
						$rows_out[] = $row_out;
					}
				}
				if ( ! empty( $rows_out ) ) {
					$block_out[ $key ] = $rows_out;
				}
			} elseif ( 'image' === $field['type'] ) {
				$image_id = isset( $values[ $key ] ) ? (int) $values[ $key ] : 0;
				if ( $image_id > 0 ) {
					$block_out[ $key ] = $image_id;
				}
			} else {
				$value = isset( $values[ $key ] ) ? tolstenko_sc_sanitize_field_value( $field, $values[ $key ] ) : '';
				if ( trim( wp_strip_all_tags( (string) $value ) ) !== '' ) {
					$block_out[ $key ] = $value;
				}
			}
		}

		if ( ! empty( $block_out ) ) {
			$out[ $slug ] = $block_out;
		} else {
			unset( $out[ $slug ] );
		}
	}

	if ( ! empty( $out ) ) {
		update_term_meta( $term_id, TOLSTENKO_SC_BLOCKS_META, $out );
	} else {
		delete_term_meta( $term_id, TOLSTENKO_SC_BLOCKS_META );
	}

	// Карточка рубрики (для блока «Слайдер рубрик услуг»).
	if ( isset( $_POST['tolstenko_sc_card'] ) && is_array( $_POST['tolstenko_sc_card'] ) ) {
		$card_raw = wp_unslash( $_POST['tolstenko_sc_card'] );
		$consult  = trim( (string) ( $card_raw['consult_url'] ?? '' ) );
		$card_out = array(
			'image'        => isset( $card_raw['image'] ) ? (int) $card_raw['image'] : 0,
			'text'         => sanitize_textarea_field( (string) ( $card_raw['text'] ?? '' ) ),
			'price'        => sanitize_text_field( (string) ( $card_raw['price'] ?? '' ) ),
			'price_prefix' => sanitize_text_field( (string) ( $card_raw['price_prefix'] ?? '' ) ),
			'consult_url'  => '' === $consult ? '' : esc_url_raw( $consult ),
		);
		$card_has_any = false;
		foreach ( $card_out as $card_value ) {
			if ( ( is_string( $card_value ) && '' !== $card_value ) || ( is_int( $card_value ) && $card_value > 0 ) ) {
				$card_has_any = true;
				break;
			}
		}
		if ( $card_has_any ) {
			update_term_meta( $term_id, TOLSTENKO_SC_CARD_META, $card_out );
		} else {
			delete_term_meta( $term_id, TOLSTENKO_SC_CARD_META );
		}
	}
}

/**
 * ФРОНТ: данные карточки рубрики услуг.
 *
 * @param int|WP_Term $term_id Термин или его ID.
 * @return array
 */
function tolstenko_get_service_term_card_data( $term_id ) {
	$term = $term_id instanceof WP_Term ? $term_id : get_term( (int) $term_id );
	if ( ! $term instanceof WP_Term ) {
		return array();
	}

	$meta = get_term_meta( $term->term_id, TOLSTENKO_SC_CARD_META, true );
	$meta = is_array( $meta ) ? $meta : array();

	$link = get_term_link( $term );
	$link = is_wp_error( $link ) ? '' : (string) $link;

	$consult_url = trim( (string) ( $meta['consult_url'] ?? '' ) );
	$has_prefix  = array_key_exists( 'price_prefix', $meta );
	$price       = trim( (string) ( $meta['price'] ?? '' ) );
	$prefix      = $has_prefix ? trim( (string) $meta['price_prefix'] ) : '';

	return array(
		'title'            => (string) $term->name,
		'text'             => trim( (string) ( $meta['text'] ?? '' ) ),
		'price'            => $price,
		'price_prefix'     => $prefix,
		'has_price_prefix' => $has_prefix,
		'image_id'         => (int) ( $meta['image'] ?? 0 ),
		'link'             => $link,
		'consult_url'      => '' !== $consult_url ? $consult_url : '#modal',
	);
}

/**
 * ФРОНТ: переопределения атрибутов блока из терм-меты для текущей категории услуг.
 * Возвращает массив вида block_{slug_underscore}_{field} => value.
 *
 * @param string  $slug Слаг блока tolstenko/*.
 * @param WP_Term $term Термин.
 * @return array<string, mixed>
 */
function tolstenko_sc_get_block_attribute_overrides( $slug, $term ) {
	if ( ! $term instanceof WP_Term ) {
		return array();
	}
	if ( ! in_array( $term->taxonomy, array( 'service_category', 'service_cat' ), true ) ) {
		return array();
	}

	$meta = get_term_meta( $term->term_id, TOLSTENKO_SC_BLOCKS_META, true );
	if ( ! is_array( $meta ) || empty( $meta[ $slug ] ) || ! is_array( $meta[ $slug ] ) ) {
		return array();
	}

	$config = tolstenko_sc_blocks_config();
	$block  = isset( $config[ $slug ] ) ? $config[ $slug ] : tolstenko_sc_auto_block_config( $slug );
	if ( ! $block || empty( $block['fields'] ) ) {
		return array();
	}

	$saved   = tolstenko_sc_normalize_block_saved( $slug, $meta[ $slug ] );
	$prefix  = 'block_' . str_replace( '-', '_', $slug ) . '_';
	$attrs   = array();

	foreach ( $block['fields'] as $key => $field ) {
		if ( ! array_key_exists( $key, $saved ) ) {
			continue;
		}
		$value = $saved[ $key ];
		if ( 'rows' === $field['type'] ) {
			if ( is_array( $value ) && ! empty( $value ) ) {
				$attrs[ $prefix . $key ] = $value;
			}
		} elseif ( 'image' === $field['type'] ) {
			if ( (int) $value > 0 ) {
				$attrs[ $prefix . $key ] = (int) $value;
			}
		} elseif ( is_scalar( $value ) ) {
			$str = (string) $value;
			if ( '' !== trim( $str ) && '' !== trim( wp_strip_all_tags( $str ) ) ) {
				$attrs[ $prefix . $key ] = $str;
			}
		}
	}

	return $attrs;
}

/**
 * Разрешаем в стандартном поле «Описание» категорий услуг (service_category) безопасный
 * пост-HTML (заголовки, абзацы, списки, таблицы, изображения), сохраняя штатный
 * wp_filter_kses для остальных таксономий.
 *
 * @param string $value    Текст описания термина.
 * @param string $taxonomy Слаг таксономии.
 * @return string
 */
function tolstenko_sc_pre_term_description_kses( $value, $taxonomy = '' ) {
	if ( 'service_category' === $taxonomy || 'service_cat' === $taxonomy ) {
		return wp_filter_post_kses( $value );
	}
	return wp_filter_kses( $value );
}

/**
 * Подмена фильтра описания терминов (kses).
 *
 * @return void
 */
function tolstenko_sc_setup_term_description_kses() {
	if ( false !== has_filter( 'pre_term_description', 'wp_filter_kses' ) ) {
		remove_filter( 'pre_term_description', 'wp_filter_kses' );
		add_filter( 'pre_term_description', 'tolstenko_sc_pre_term_description_kses', 10, 2 );
	}
}
add_action( 'init', 'tolstenko_sc_setup_term_description_kses', 20 );
add_action( 'set_current_user', 'tolstenko_sc_setup_term_description_kses', 20 );

/**
 * Текущий терм хабовой страницы категории услуг или null вне хаба.
 *
 * @return WP_Term|null
 */
function tolstenko_sc_get_current_hub_term() {
	$term = get_query_var( 'tolstenko_service_category_term' );
	if ( $term instanceof WP_Term && 'service_category' === $term->taxonomy ) {
		return $term;
	}
	if ( function_exists( 'is_tax' ) && is_tax( 'service_category' ) ) {
		$queried = get_queried_object();
		if ( $queried instanceof WP_Term && 'service_category' === $queried->taxonomy ) {
			return $queried;
		}
	}
	return null;
}

/**
 * HTML-контент стандартного поля «Описание» категории услуг.
 *
 * @param WP_Term|null $term Термин.
 * @return string
 */
function tolstenko_sc_get_hub_description_html( $term = null ) {
	$term = $term instanceof WP_Term ? $term : tolstenko_sc_get_current_hub_term();
	if ( ! $term instanceof WP_Term || 'service_category' !== $term->taxonomy ) {
		return '';
	}

	$raw = trim( (string) $term->description );
	if ( '' === $raw ) {
		return '';
	}

	$is_blocks = function_exists( 'has_blocks' ) && function_exists( 'do_blocks' ) && has_blocks( $raw );
	$html      = $is_blocks ? (string) do_blocks( $raw ) : $raw;

	if ( function_exists( 'wptexturize' ) ) {
		$html = (string) wptexturize( $html );
	}
	if ( ! $is_blocks && function_exists( 'wpautop' ) ) {
		$html = (string) wpautop( $html );
	}
	if ( ! $is_blocks && function_exists( 'shortcode_unautop' ) ) {
		$html = (string) shortcode_unautop( $html );
	}
	if ( function_exists( 'do_shortcode' ) ) {
		$html = (string) do_shortcode( $html );
	}

	$html = function_exists( 'tolstenko_kses_html' ) ? (string) tolstenko_kses_html( $html ) : wp_kses_post( $html );
	return trim( $html );
}

/**
 * Выводит контейнер с описанием хаба (как контент статьи) один раз на термин.
 * Вызывается в template-parts/blocks/faq.php перед секцией FAQ и как fallback в taxonomy-service_category.php.
 *
 * @param WP_Term|null $term Термин.
 * @return void
 */
function tolstenko_sc_render_service_hub_description( $term = null ) {
	static $rendered_terms = array();

	$term = $term instanceof WP_Term ? $term : tolstenko_sc_get_current_hub_term();
	if ( ! $term instanceof WP_Term || 'service_category' !== $term->taxonomy ) {
		return;
	}

	$term_id = (int) $term->term_id;
	if ( $term_id <= 0 || ! empty( $rendered_terms[ $term_id ] ) ) {
		return;
	}
	$rendered_terms[ $term_id ] = true;

	$html      = tolstenko_sc_get_hub_description_html( $term );
	$has_text  = trim( wp_strip_all_tags( $html, true ) ) !== '';
	$has_media = (bool) preg_match( '/<(?:img|iframe|video|figure|svg)\b/i', $html );
	if ( ! $has_text && ! $has_media ) {
		return;
	}

	get_template_part(
		'pages/sections/service-hub-description',
		null,
		array(
			'description_html' => $html,
			'term'             => $term,
		)
	);
}
