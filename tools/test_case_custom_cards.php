<?php
/**
 * Тест логики кастомных карточек блока «Кейсы».
 * Запуск: php tools/test_case_custom_cards.php
 */

define( 'ABSPATH', __DIR__ . '/' );

function tolstenko_kses_html( $v ) { return is_string( $v ) ? strip_tags( $v ) : ''; }
function sanitize_key( $v ) { return strtolower( preg_replace( '/[^a-z0-9_\-]/i', '', (string) $v ) ); }
function sanitize_text_field( $v ) { return trim( strip_tags( (string) $v ) ); }
function esc_url_raw( $v ) { return (string) $v; }
function get_post_type( $id ) {
	$map = array( 10 => 'case', 11 => 'case', 20 => 'service', 99 => 'page' );
	return $map[ (int) $id ] ?? false;
}
function get_post_status( $id ) { return in_array( (int) $id, array( 10, 11, 20 ), true ) ? 'publish' : false; }
function get_permalink( $id ) { return 'https://site.test/?p=' . (int) $id; }
function get_the_title( $id ) { return 'Запись #' . (int) $id; }
function get_post_meta( $id, $key, $single = false ) {
	if ( (int) $id === 10 ) {
		$meta = array(
			'case_title'   => 'Кейс: рост продаж',
			'case_text'    => 'Увеличили выручку на 240%.',
			'case_link'    => '',
			'case_service' => 20,
			'case_items'   => array(
				array( 'value' => '240%', 'text' => 'рост выручки' ),
				array( 'value' => 'x3', 'text' => 'заявки' ),
			),
		);
		return $meta[ $key ] ?? '';
	}
	return '';
}
function get_post_thumbnail_id( $id ) { return (int) $id === 10 ? 555 : 0; }
function wp_get_attachment_image_url( $id, $size = 'large' ) { return 'https://site.test/img/' . (int) $id . '.jpg'; }
function is_wp_error( $v ) { return false; }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_url( $s ) { return (string) $s; }
function esc_textarea( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function checked( $a, $b = true ) { echo ( (string) $a === (string) $b ) ? ' checked' : ''; }
function submit_button( $s = null ) {}
function wp_json_encode( $v ) { return json_encode( $v, JSON_UNESCAPED_UNICODE ); }
function add_action() {}
function add_menu_page() {}
function add_submenu_page() {}
function get_option( $k, $d = false ) { return $d; }
class WP_Post {
	public $ID;
	public $post_type;
	public function __construct( $id, $type ) { $this->ID = $id; $this->post_type = $type; }
}
function get_posts( $args = array() ) {
	if ( ( $args['post_type'] ?? '' ) === 'case' ) {
		return array( new WP_Post( 10, 'case' ), new WP_Post( 11, 'case' ) );
	}
	return array();
}

// Загрузка нужных функций из исходников.
$src    = file_get_contents( __DIR__ . '/../inc/block-defaults-admin.php' );
$fnsrc  = file_get_contents( __DIR__ . '/../functions.php' );
$targets = array(
	$src   => array( 'tolstenko_sanitize_service_section_ids', 'tolstenko_sanitize_case_custom_cards', 'tolstenko_is_list_array', 'tolstenko_merge_block_defaults_data', 'tolstenko_get_block_defaults', 'tolstenko_block_defaults_schema' ),
	$fnsrc => array( 'tolstenko_get_case_card_data', 'tolstenko_get_case_custom_card_data' ),
);
foreach ( $targets as $code => $fns ) {
	foreach ( $fns as $fn ) {
		if ( ! preg_match( '/\nfunction ' . preg_quote( $fn, '/' ) . '\s*\(.*?\n}\r?\n/s', $code, $m ) ) {
			fwrite( STDERR, "NOT FOUND: $fn\n" );
			exit( 1 );
		}
		eval( $m[0] );
	}
}

$fail = 0;
function check( $label, $cond ) {
	global $fail;
	if ( $cond ) { echo "  OK   $label\n"; } else { echo "  FAIL $label\n"; $fail++; }
}

echo "== 1. Схема case_section ==\n";
$schema = tolstenko_block_defaults_schema();
check( 'ключ use_post_select есть', array_key_exists( 'use_post_select', $schema['case_section'] ) );
check( 'use_post_select = true по умолчанию', $schema['case_section']['use_post_select'] === true );
check( 'custom_cards = array()', $schema['case_section']['custom_cards'] === array() );

echo "== 2. Санитизация custom_cards ==\n";
$raw = array(
	array(
		'record_id'  => '10',
		'title'      => 'Мой заголовок',
		'text'       => '',
		'url'        => '',
		'service_id' => '20',
		'image_id'   => '777',
		'items'      => array(
			array( 'value' => '10%', 'text' => 'рост' ),
			array( 'value' => '', 'text' => '' ),
		),
	),
	array(
		'record_id'  => '99',
		'title'      => 'С именем',
		'text'       => '', 'url' => '',
		'service_id' => '10', 'image_id' => '0', 'items' => array(),
	),
	array(),
	array( 'record_id' => 11, 'title' => 'Только запись' ),
);
$cards = tolstenko_sanitize_case_custom_cards( $raw );
check( 'пустые строки отброшены (3 карточки)', count( $cards ) === 3 );
check( 'record_id приведён к int', $cards[0]['record_id'] === 10 );
check( 'service_id int', $cards[0]['service_id'] === 20 );
check( 'image_id int', $cards[0]['image_id'] === 777 );
check( 'не-кейс record_id → 0', $cards[1]['record_id'] === 0 );
check( 'не-услуга service_id → 0', $cards[1]['service_id'] === 0 );
check( 'пустые показатели отброшены', count( $cards[0]['items'] ) === 1 );
check( 'показатель сохранён', $cards[0]['items'][0] === array( 'value' => '10%', 'text' => 'рост' ) );
check( 'не массив → пусто', tolstenko_sanitize_case_custom_cards( 'junk' ) === array() );

echo "== 3. tolstenko_get_case_custom_card_data ==\n";
$d = tolstenko_get_case_custom_card_data( array( 'record_id' => 10 ) );
check( 'title из записи', $d['title'] === 'Кейс: рост продаж' );
check( 'text из записи', $d['text'] === 'Увеличили выручку на 240%.' );
check( 'link fallback = permalink', $d['link'] === 'https://site.test/?p=10' );
check( 'service_id из записи', $d['service_id'] === 20 );
check( 'service_url собран', $d['service_url'] === 'https://site.test/?p=20' );
check( 'image из миниатюры записи', $d['image_id'] === 555 && $d['image_url'] === 'https://site.test/img/555.jpg' );
check( 'показатели из записи', count( $d['items'] ) === 2 );
check( 'image_alt = title при пустом alt', $d['image_alt'] === 'Кейс: рост продаж' );

$d2 = tolstenko_get_case_custom_card_data( array(
	'record_id' => 10,
	'title'     => 'Кастомный заголовок',
	'url'       => 'https://other.test/case',
	'image_id'  => 888,
	'items'     => array( array( 'value' => '99%', 'text' => 'кастом' ) ),
) );
check( 'кастомный title перебивает', $d2['title'] === 'Кастомный заголовок' );
check( 'кастомная ссылка перебивает', $d2['link'] === 'https://other.test/case' );
check( 'кастомная картинка перебивает', $d2['image_id'] === 888 );
check( 'кастомные показатели перебивают', count( $d2['items'] ) === 1 && $d2['items'][0]['value'] === '99%' );
check( 'не переданные поля из записи', $d2['text'] === 'Увеличили выручку на 240%.' && $d2['service_id'] === 20 );

$d3 = tolstenko_get_case_custom_card_data( array(
	'title' => 'Без записи',
	'text'  => 'Текст',
	'url'   => 'https://x.test',
	'items' => array( array( 'value' => '1', 'text' => '' ), array( 'value' => '', 'text' => '' ) ),
) );
check( 'без record_id нет fallback', $d3['service_id'] === 0 && $d3['image_id'] === 0 && $d3['link'] === 'https://x.test' );
check( 'пустые показатели отфильтрованы', count( $d3['items'] ) === 1 );

echo "== 4. Слияние дефолтов (merge) ==\n";
$merged = tolstenko_merge_block_defaults_data(
	$schema['case_section'],
	array( 'use_post_select' => false, 'custom_cards' => $cards, 'title' => 'Кейсы клиентов' )
);
check( 'use_post_select = false после сохранения', $merged['use_post_select'] === false );
check( 'custom_cards передан списком', count( $merged['custom_cards'] ) === 3 );
check( 'title обновлён', $merged['title'] === 'Кейсы клиентов' );
check( 'posts_per_page из схемы сохранён', $merged['posts_per_page'] === 4 );

echo "== 5. Геттер дефолтов блока ==\n";
$out = tolstenko_get_block_defaults( 'case_section' );
check( 'get_block_defaults → use_post_select true', $out['use_post_select'] === true );
check( 'get_block_defaults → custom_cards array', is_array( $out['custom_cards'] ) );

echo "\n";
if ( $fail === 0 ) { echo "ALL TESTS PASSED\n"; exit( 0 ); }
echo "FAILED: $fail\n";
exit( 1 );