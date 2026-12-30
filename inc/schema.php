<?php
/**
 * Schema.org JSON-LD (Yoast SEO graph):
 * - Organization / ProfessionalService / Person — сквозные сущности;
 * - BlogPosting — статьи блога;
 * - CollectionPage + ItemList — /blog/, рубрики блога, /services/, рубрики услуг;
 * - Service + WebPage + Offer + BreadcrumbList — страницы услуг.
 *
 * Дополняет граф Yoast через wpseo_schema_graph, чтобы не выводить дубли JSON-LD.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Домен сайта с завершающим слешем.
 *
 * @return string
 */
function tolstenko_schema_site_url() {
	return trailingslashit( home_url( '/' ) );
}

/**
 * @return string
 */
function tolstenko_schema_org_id() {
	return tolstenko_schema_site_url() . '#organization';
}

/**
 * @return string
 */
function tolstenko_schema_professional_id() {
	return tolstenko_schema_site_url() . '#professional-service';
}

/**
 * @return string
 */
function tolstenko_schema_person_id() {
	return tolstenko_schema_site_url() . '#person';
}

/**
 * Данные контактов из настроек темы.
 *
 * @return array
 */
function tolstenko_schema_contact_data() {
	if ( function_exists( 'tolstenko_get_contact_data' ) ) {
		$data = tolstenko_get_contact_data( true );
		if ( is_array( $data ) ) {
			return $data;
		}
	}
	$data = get_option( 'tolstenko_contact_data', array() );
	return is_array( $data ) ? $data : array();
}

/**
 * Данные Organization.
 *
 * @return array{name:string,description:string,logo:string,email:string,sameAs:string[]}
 */
function tolstenko_schema_organization_data() {
	static $data = null;
	if ( is_array( $data ) ) {
		return $data;
	}

	$contact = tolstenko_schema_contact_data();

	$name = (string) apply_filters( 'tolstenko_schema_organization_name', 'Толстенко Маркетинг' );

	$description = trim( (string) get_bloginfo( 'description' ) );
	if ( $description === '' ) {
		$front_id = (int) get_option( 'page_on_front' );
		if ( $front_id <= 0 ) {
			$front_id = (int) get_option( 'page_for_posts' );
		}
		if ( $front_id > 0 ) {
			$meta = (string) get_post_meta( $front_id, '_yoast_wpseo_metadesc', true );
			$description = tolstenko_schema_plain_text( $meta );
		}
		if ( $description === '' ) {
			$titles = get_option( 'wpseo_titles', array() );
			if ( is_array( $titles ) && ! empty( $titles['metadesc-home-wpseo'] ) ) {
				$description = tolstenko_schema_plain_text( $titles['metadesc-home-wpseo'] );
			}
		}
	}
	$description = (string) apply_filters( 'tolstenko_schema_organization_description', $description );

	$logo = '';
	$custom_logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id > 0 ) {
		$logo = (string) wp_get_attachment_image_url( $custom_logo_id, 'full' );
	}
	if ( $logo === '' ) {
		$logo = get_template_directory_uri() . '/assets/img/logo.svg';
	}
	$logo = (string) apply_filters( 'tolstenko_schema_organization_logo', $logo );

	$email = '';
	if ( ! empty( $contact['email'] ) ) {
		$email = sanitize_email( (string) $contact['email'] );
	}

	$phone = '';
	if ( ! empty( $contact['phone_href'] ) ) {
		$phone = (string) $contact['phone_href'];
	} elseif ( ! empty( $contact['phone'] ) ) {
		$digits = preg_replace( '/\D+/', '', (string) $contact['phone'] );
		if ( $digits !== '' ) {
			if ( $digits[0] === '8' ) {
				$phone = '+7' . substr( $digits, 1 );
			} elseif ( $digits[0] === '7' ) {
				$phone = '+' . $digits;
			} else {
				$phone = '+7' . $digits;
			}
		}
	}

	$same_as = array();
	foreach ( array( 'socials', 'socials_rgb' ) as $key ) {
		if ( empty( $contact[ $key ] ) || ! is_array( $contact[ $key ] ) ) {
			continue;
		}
		foreach ( $contact[ $key ] as $row ) {
			if ( ! is_array( $row ) || ( isset( $row['enabled'] ) && empty( $row['enabled'] ) ) ) {
				continue;
			}
			$link = isset( $row['link'] ) ? esc_url_raw( trim( (string) $row['link'] ) ) : '';
			if ( $link !== '' ) {
				$same_as[] = $link;
			}
		}
	}
	if ( ! empty( $contact['telegram'] ) ) {
		$link = esc_url_raw( trim( (string) $contact['telegram'] ) );
		if ( $link !== '' ) {
			$same_as[] = $link;
		}
	}
	$same_as = array_values( array_unique( array_filter( $same_as ) ) );

	$data = array(
		'name'        => $name,
		'description' => $description,
		'logo'        => $logo,
		'email'       => $email,
		'phone'       => $phone,
		'sameAs'      => $same_as,
	);

	return $data;
}

/**
 * Имя Александра Толстенко (главный автор из настроек темы).
 *
 * @return string
 */
function tolstenko_schema_person_name() {
	$name = '';
	if ( function_exists( 'tolstenko_get_blog_main_author' ) ) {
		$author = tolstenko_get_blog_main_author();
		if ( is_array( $author ) && ! empty( $author['name'] ) ) {
			$name = (string) $author['name'];
		}
	}
	if ( $name === '' ) {
		$name = 'Александр Толстенко';
	}
	return (string) apply_filters( 'tolstenko_schema_person_name', $name );
}

/**
 * Должность главного автора из настроек темы.
 *
 * @return string
 */
function tolstenko_schema_person_job_title() {
	$title = '';
	if ( function_exists( 'tolstenko_get_blog_main_author' ) ) {
		$author = tolstenko_get_blog_main_author();
		if ( is_array( $author ) ) {
			$title = trim( (string) ( $author['job_title'] ?? '' ) );
			if ( $title === '' ) {
				$title = trim( (string) ( $author['position'] ?? '' ) );
			}
		}
	}
	return (string) apply_filters( 'tolstenko_schema_person_job_title', $title );
}

/**
 * Очистка текста для JSON-LD.
 *
 * @param mixed $value Значение.
 * @return string
 */
function tolstenko_schema_plain_text( $value ) {
	$value = wp_strip_all_tags( (string) $value );
	$value = html_entity_decode( $value, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$value = preg_replace( '/\s+/u', ' ', $value );
	return trim( (string) $value );
}

/**
 * @param array $node Узел графа.
 * @param string $type Тип.
 * @return bool
 */
function tolstenko_schema_node_has_type( $node, $type ) {
	if ( ! is_array( $node ) || empty( $node['@type'] ) ) {
		return false;
	}
	$types = is_array( $node['@type'] ) ? $node['@type'] : array( $node['@type'] );
	return in_array( $type, $types, true );
}

/**
 * Индекс узла с нужным @id.
 *
 * @param array $graph Граф.
 * @param string $id @id.
 * @return int|null
 */
function tolstenko_schema_find_index_by_id( $graph, $id ) {
	if ( $id === '' ) {
		return null;
	}
	foreach ( $graph as $index => $node ) {
		if ( is_array( $node ) && isset( $node['@id'] ) && (string) $node['@id'] === $id ) {
			return (int) $index;
		}
	}
	return null;
}

/**
 * @param array $graph Граф.
 * @param string $type Тип.
 * @return string @id первого узла этого типа.
 */
function tolstenko_schema_find_id_by_type( $graph, $type ) {
	foreach ( $graph as $node ) {
		if ( tolstenko_schema_node_has_type( $node, $type ) && ! empty( $node['@id'] ) ) {
			return (string) $node['@id'];
		}
	}
	return '';
}

/**
 * Индекс основного узла страницы (WebPage / CollectionPage).
 *
 * @param array $graph Граф.
 * @return int|null
 */
function tolstenko_schema_page_node_index( $graph ) {
	foreach ( $graph as $index => $node ) {
		if ( ! is_array( $node ) ) {
			continue;
		}
		$types = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		if ( array_intersect( array( 'WebPage', 'CollectionPage' ), $types ) ) {
			return (int) $index;
		}
	}
	return null;
}

/**
 * Добавляет узел в граф или дополняет существующий с тем же @id недостающими полями.
 *
 * @param array $graph Граф (по ссылке).
 * @param array $node  Узел.
 * @return int Индекс узла.
 */
function tolstenko_schema_upsert_node( &$graph, $node ) {
	if ( empty( $node['@id'] ) ) {
		$graph[] = $node;
		return count( $graph ) - 1;
	}

	$id    = (string) $node['@id'];
	$index = tolstenko_schema_find_index_by_id( $graph, $id );
	if ( $index !== null ) {
		foreach ( $node as $key => $value ) {
			$exists = array_key_exists( $key, $graph[ $index ] );
			$empty  = ! $exists
				|| $graph[ $index ][ $key ] === ''
				|| $graph[ $index ][ $key ] === null
				|| ( is_array( $graph[ $index ][ $key ] ) && empty( $graph[ $index ][ $key ] ) );
			if ( $empty ) {
				$graph[ $index ][ $key ] = $value;
			}
		}
		return $index;
	}

	$graph[] = $node;
	return count( $graph ) - 1;
}

/**
 * Ссылка на страницу-листинг (/blog/, /services/).
 *
 * @param string $slug Slug страницы.
 * @return string
 */
function tolstenko_schema_listing_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post && $page->post_status === 'publish' ) {
		$url = get_permalink( $page );
		if ( is_string( $url ) && $url !== '' ) {
			return $url;
		}
	}
	return home_url( user_trailingslashit( $slug ) );
}

/**
 * Замена BreadcrumbList в графе Yoast.
 *
 * @param array $graph      Граф (по ссылке).
 * @param int   $page_index Индекс WebPage/CollectionPage.
 * @param array<int, array{name:string,url:string}> $items Пункты.
 */
function tolstenko_schema_replace_breadcrumbs( &$graph, $page_index, array $items ) {
	$page = isset( $graph[ $page_index ] ) && is_array( $graph[ $page_index ] ) ? $graph[ $page_index ] : array();
	if ( empty( $page ) ) {
		return;
	}

	$list = array();
	$pos  = 1;
	foreach ( $items as $item ) {
		$name = isset( $item['name'] ) ? tolstenko_schema_plain_text( $item['name'] ) : '';
		$url  = isset( $item['url'] ) ? esc_url_raw( (string) $item['url'] ) : '';
		if ( $name === '' || $url === '' ) {
			continue;
		}
		$list[] = array(
			'@type'    => 'ListItem',
			'position' => $pos,
			'name'     => $name,
			'item'     => $url,
		);
		$pos++;
	}
	if ( empty( $list ) ) {
		return;
	}

	$breadcrumb_id = ! empty( $page['breadcrumb']['@id'] ) ? (string) $page['breadcrumb']['@id'] : '';
	if ( $breadcrumb_id === '' ) {
		$page_id       = ! empty( $page['@id'] ) ? (string) $page['@id'] : home_url( '/' );
		$breadcrumb_id = $page_id . '#breadcrumb';
	}
	$page['breadcrumb'] = array( '@id' => $breadcrumb_id );
	$graph[ $page_index ] = $page;

	$bc_index = tolstenko_schema_find_index_by_id( $graph, $breadcrumb_id );
	if ( $bc_index === null ) {
		foreach ( $graph as $index => $node ) {
			if ( tolstenko_schema_node_has_type( $node, 'BreadcrumbList' ) ) {
				$bc_index = (int) $index;
				break;
			}
		}
	}

	if ( $bc_index === null ) {
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $breadcrumb_id,
			'itemListElement' => $list,
		);
		return;
	}

	$graph[ $bc_index ]['@type']           = 'BreadcrumbList';
	$graph[ $bc_index ]['@id']             = $breadcrumb_id;
	$graph[ $bc_index ]['itemListElement'] = $list;
}

/**
 * Число из строки цены («80 000» → 80000).
 *
 * @param mixed $raw Строка цены.
 * @return int
 */
function tolstenko_schema_price_value( $raw ) {
	$raw = str_replace( array( '&nbsp;', "\xC2\xA0" ), ' ', (string) $raw );
	$digits = preg_replace( '/\D+/', '', $raw );
	return $digits !== '' ? (int) $digits : 0;
}

/**
 * Описание записи: Yoast metadesc → excerpt → начало контента.
 *
 * @param int $post_id Post ID.
 * @param string $fallback Запасной текст.
 * @return string
 */
function tolstenko_schema_post_description( $post_id, $fallback = '' ) {
	$post_id = (int) $post_id;
	$meta    = (string) get_post_meta( $post_id, '_yoast_wpseo_metadesc', true );
	if ( trim( $meta ) !== '' ) {
		return tolstenko_schema_plain_text( $meta );
	}
	$post = get_post( $post_id );
	if ( $post instanceof WP_Post ) {
		if ( trim( (string) $post->post_excerpt ) !== '' ) {
			return tolstenko_schema_plain_text( $post->post_excerpt );
		}
		$text = wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) $post->post_content ) ), 30, '…' );
		if ( trim( $text ) !== '' ) {
			return tolstenko_schema_plain_text( $text );
		}
	}
	return tolstenko_schema_plain_text( $fallback );
}

/**
 * Описание термина: Yoast desc → описание термина → fallback.
 *
 * @param WP_Term $term Термин.
 * @param string $fallback Запасной текст.
 * @return string
 */
function tolstenko_schema_term_description( $term, $fallback = '' ) {
	if ( ! ( $term instanceof WP_Term ) ) {
		return tolstenko_schema_plain_text( $fallback );
	}
	$meta = (string) get_term_meta( $term->term_id, 'wpseo_desc_' . $term->taxonomy, true );
	if ( trim( $meta ) !== '' ) {
		return tolstenko_schema_plain_text( $meta );
	}
	if ( trim( (string) $term->description ) !== '' ) {
		return tolstenko_schema_plain_text( $term->description );
	}
	return tolstenko_schema_plain_text( $fallback );
}

/**
 * Список опубликованных статей блога для ItemList.
 *
 * @param WP_Term|null $term Рубрика (null — все статьи).
 * @return array<int, array<string, mixed>>
 */
function tolstenko_schema_blog_list_items( $term = null ) {
	$args = array(
		'post_type'              => 'blog',
		'post_status'            => 'publish',
		'posts_per_page'         => -1,
		'orderby'                => 'date',
		'order'                  => 'DESC',
		'fields'                 => 'ids',
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
		'ignore_sticky_posts'    => true,
	);

	if ( $term instanceof WP_Term ) {
		$args['tax_query'] = array(
			array(
				'taxonomy'         => 'blog_cat',
				'field'            => 'term_id',
				'terms'            => (int) $term->term_id,
				'include_children' => true,
			),
		);
	}

	$ids = get_posts( $args );
	if ( empty( $ids ) || ! is_array( $ids ) ) {
		return array();
	}

	$items = array();
	$pos   = 1;
	foreach ( $ids as $post_id ) {
		$post_id = (int) $post_id;
		$url     = get_permalink( $post_id );
		if ( ! is_string( $url ) || $url === '' ) {
			continue;
		}
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $pos,
			'name'     => tolstenko_schema_plain_text( get_the_title( $post_id ) ),
			'url'      => esc_url_raw( $url ),
		);
		$pos++;
	}
	return $items;
}

/**
 * Элемент ItemList для услуги.
 *
 * @param WP_Post $post   Услуга.
 * @param int     $pos    Позиция.
 * @param string  $org_id @id Organization.
 * @return array<string, mixed>|null
 */
function tolstenko_schema_service_list_item( $post, $pos, $org_id ) {
	if ( ! ( $post instanceof WP_Post ) ) {
		return null;
	}
	$url = get_permalink( $post );
	if ( ! is_string( $url ) || $url === '' ) {
		return null;
	}

	$card = function_exists( 'tolstenko_get_service_card_data' )
		? tolstenko_get_service_card_data( $post->ID )
		: array();

	$name = tolstenko_schema_plain_text( get_the_title( $post ) );
	$desc = isset( $card['description'] ) ? tolstenko_schema_plain_text( $card['description'] ) : '';
	if ( $desc === '' ) {
		$desc = tolstenko_schema_post_description( $post->ID );
	}

	$item = array(
		'@type'    => 'Service',
		'name'     => $name,
		'url'      => esc_url_raw( $url ),
		'provider' => array( '@id' => $org_id ),
	);
	if ( $desc !== '' ) {
		$item['description'] = $desc;
	}
	$price = isset( $card['price_from'] ) ? tolstenko_schema_price_value( $card['price_from'] ) : 0;
	if ( $price > 0 ) {
		$item['offers'] = array(
			'@type'         => 'AggregateOffer',
			'lowPrice'      => (string) $price,
			'priceCurrency' => 'RUB',
		);
	}

	return array(
		'@type'    => 'ListItem',
		'position' => (int) $pos,
		'item'     => $item,
	);
}

/**
 * Список опубликованных услуг для ItemList.
 *
 * @param WP_Term|null $term   Рубрика услуг (null — все услуги).
 * @param string       $org_id @id Organization.
 * @return array<int, array<string, mixed>>
 */
function tolstenko_schema_service_list_items( $term = null, $org_id = '' ) {
	$args = array(
		'post_type'              => 'service',
		'post_status'            => 'publish',
		'posts_per_page'         => -1,
		'orderby'                => 'date',
		'order'                  => 'DESC',
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
	);

	if ( $term instanceof WP_Term ) {
		$args['tax_query'] = array(
			array(
				'taxonomy'         => 'service_category',
				'field'            => 'term_id',
				'terms'            => (int) $term->term_id,
				'include_children' => true,
			),
		);
	}

	$posts = get_posts( $args );
	if ( empty( $posts ) || ! is_array( $posts ) ) {
		return array();
	}

	$items = array();
	$pos   = 1;
	foreach ( $posts as $post ) {
		$item = tolstenko_schema_service_list_item( $post, $pos, $org_id );
		if ( $item !== null ) {
			$items[] = $item;
			$pos++;
		}
	}
	return $items;
}

/**
 * Расширение графа Yoast SEO.
 *
 * @param array $graph   Граф.
 * @param mixed $context Контекст Yoast.
 * @return array
 */
function tolstenko_schema_extend_graph( $graph, $context = null ) {
	if ( ! is_array( $graph ) || is_404() ) {
		return $graph;
	}

	$site_url      = tolstenko_schema_site_url();
	$org_id        = tolstenko_schema_org_id();
	$professional_id = tolstenko_schema_professional_id();
	$person_id     = tolstenko_schema_person_id();
	$website_id    = tolstenko_schema_find_id_by_type( $graph, 'WebSite' );
	if ( $website_id === '' ) {
		$website_id = $site_url . '#website';
	}

	$org_data = tolstenko_schema_organization_data();

	// Organization — сквозной узел.
	$org_node = array(
		'@type' => 'Organization',
		'@id'   => $org_id,
		'name'  => $org_data['name'],
		'url'   => $site_url,
	);
	if ( $org_data['description'] !== '' ) {
		$org_node['description'] = $org_data['description'];
	}
	if ( $org_data['logo'] !== '' ) {
		$org_node['logo'] = array(
			'@type' => 'ImageObject',
			'url'   => esc_url_raw( $org_data['logo'] ),
		);
	}
	if ( $org_data['email'] !== '' ) {
		$org_node['email'] = $org_data['email'];
	}
	if ( $org_data['phone'] !== '' ) {
		$org_node['telephone'] = $org_data['phone'];
	}
	if ( ! empty( $org_data['sameAs'] ) ) {
		$org_node['sameAs'] = $org_data['sameAs'];
	}
	tolstenko_schema_upsert_node( $graph, $org_node );

	// ProfessionalService — на уровне компании.
	$professional = array(
		'@type'              => 'ProfessionalService',
		'@id'                => $professional_id,
		'name'               => $org_data['name'],
		'url'                => $site_url,
		'parentOrganization' => array( '@id' => $org_id ),
	);
	if ( $org_data['description'] !== '' ) {
		$professional['description'] = $org_data['description'];
	}
	if ( $org_data['logo'] !== '' ) {
		$professional['logo'] = array(
			'@type' => 'ImageObject',
			'url'   => esc_url_raw( $org_data['logo'] ),
		);
	}
	if ( $org_data['email'] !== '' ) {
		$professional['email'] = $org_data['email'];
	}
	if ( $org_data['phone'] !== '' ) {
		$professional['telephone'] = $org_data['phone'];
	}
	if ( ! empty( $org_data['sameAs'] ) ) {
		$professional['sameAs'] = $org_data['sameAs'];
	}
	tolstenko_schema_upsert_node( $graph, $professional );

	// Person — Александр Толстенко.
	$person_name = tolstenko_schema_person_name();
	$existing_person_id = '';
	foreach ( $graph as $node ) {
		if ( ! tolstenko_schema_node_has_type( $node, 'Person' ) || empty( $node['@id'] ) ) {
			continue;
		}
		$node_name = isset( $node['name'] ) ? tolstenko_schema_plain_text( $node['name'] ) : '';
		if ( $node_name !== '' && $node_name === $person_name ) {
			$existing_person_id = (string) $node['@id'];
			break;
		}
	}
	if ( $existing_person_id !== '' ) {
		$person_id = $existing_person_id;
	} else {
		$person = array(
			'@type'    => 'Person',
			'@id'      => $person_id,
			'name'     => $person_name,
			'url'      => $site_url,
			'worksFor' => array( '@id' => $org_id ),
		);
		$job_title = tolstenko_schema_person_job_title();
		if ( $job_title !== '' ) {
			$person['jobTitle'] = $job_title;
		}
		tolstenko_schema_upsert_node( $graph, $person );
	}
	tolstenko_schema_upsert_node( $graph, array( '@id' => $org_id, 'founder' => array( '@id' => $person_id ) ) );
	tolstenko_schema_upsert_node( $graph, array( '@id' => $professional_id, 'founder' => array( '@id' => $person_id ) ) );

	// WebSite: имя/описание сайта и publisher.
	$web_index = tolstenko_schema_find_index_by_id( $graph, $website_id );
	if ( $web_index !== null ) {
		$web_name = isset( $graph[ $web_index ]['name'] ) ? trim( (string) $graph[ $web_index ]['name'] ) : '';
		if ( $web_name === '' || preg_match( '/^[a-z0-9.-]+\.[a-z]{2,}$/i', $web_name ) ) {
			$graph[ $web_index ]['name'] = $org_data['name'];
		}
		if ( empty( $graph[ $web_index ]['description'] ) && $org_data['description'] !== '' ) {
			$graph[ $web_index ]['description'] = $org_data['description'];
		}
		if ( empty( $graph[ $web_index ]['publisher'] ) ) {
			$graph[ $web_index ]['publisher'] = array( '@id' => $org_id );
		}
	}

	$page_index = tolstenko_schema_page_node_index( $graph );
	if ( $page_index === null ) {
		return $graph;
	}

	$page = $graph[ $page_index ];
	$page_id = ! empty( $page['@id'] ) ? (string) $page['@id'] : ( is_object( $context ) && ! empty( $context->canonical ) ? (string) $context->canonical : home_url( '/' ) );
	$page_url = ! empty( $page['url'] ) ? (string) $page['url'] : $page_id;

	if ( empty( $graph[ $page_index ]['isPartOf'] ) ) {
		$graph[ $page_index ]['isPartOf'] = array( '@id' => $website_id );
	}
	if ( empty( $graph[ $page_index ]['publisher'] ) ) {
		$graph[ $page_index ]['publisher'] = array( '@id' => $org_id );
	}

	// Статья блога: BlogPosting.
	if ( is_singular( 'blog' ) ) {
		$post = get_queried_object();
		if ( ! ( $post instanceof WP_Post ) ) {
			return $graph;
		}
		$post_id = (int) $post->ID;
		$title   = tolstenko_schema_plain_text( get_the_title( $post ) );
		$desc    = tolstenko_schema_post_description( $post_id );
		$image   = get_the_post_thumbnail_url( $post_id, 'full' );

		$director = function_exists( 'tolstenko_get_single_blog_director' )
			? tolstenko_get_single_blog_director( $post_id )
			: array();
		$author_name = is_array( $director ) && ! empty( $director['name'] )
			? tolstenko_schema_plain_text( $director['name'] )
			: '';
		if ( $author_name === '' ) {
			$author_name = tolstenko_schema_plain_text( get_the_author_meta( 'display_name', (int) $post->post_author ) );
		}
		if ( $author_name === '' ) {
			$author_name = $person_name;
		}
		$author = array(
			'@type' => 'Person',
			'name'  => $author_name,
		);
		if ( $author_name === $person_name ) {
			$author['@id'] = $person_id;
		}
		if ( is_array( $director ) && ! empty( $director['title'] ) ) {
			$author_job = tolstenko_schema_plain_text( $director['title'] );
			if ( $author_job !== '' ) {
				$author['jobTitle'] = $author_job;
			}
		}
		if ( is_array( $director ) && ! empty( $director['photo'] ) ) {
			$photo = wp_get_attachment_image_url( (int) $director['photo'], 'full' );
			if ( is_string( $photo ) && $photo !== '' ) {
				$author['image'] = esc_url_raw( $photo );
			}
		}

		$blogposting_id = $page_id . '#blogposting';
		$blogposting    = array(
			'@type'            => 'BlogPosting',
			'@id'              => $blogposting_id,
			'headline'         => $title,
			'author'           => $author,
			'datePublished'    => get_post_time( 'c', true, $post ),
			'dateModified'     => get_post_modified_time( 'c', true, $post ),
			'publisher'        => array( '@id' => $org_id ),
			'inLanguage'       => get_bloginfo( 'language' ),
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id'   => $page_id,
			),
		);
		if ( $desc !== '' ) {
			$blogposting['description'] = $desc;
		}
		if ( is_string( $image ) && $image !== '' ) {
			$blogposting['image'] = esc_url_raw( $image );
		}
		tolstenko_schema_upsert_node( $graph, $blogposting );

		$graph[ $page_index ]['mainEntity'] = array( '@id' => $blogposting_id );
		if ( empty( $graph[ $page_index ]['description'] ) && $desc !== '' ) {
			$graph[ $page_index ]['description'] = $desc;
		}

		$blog_url = tolstenko_schema_listing_url( 'blog' );
		$term     = function_exists( 'tolstenko_get_primary_term' )
			? tolstenko_get_primary_term( $post, 'blog_cat' )
			: null;
		if ( ! ( $term instanceof WP_Term ) ) {
			$terms = get_the_terms( $post_id, 'blog_cat' );
			if ( is_array( $terms ) && ! empty( $terms ) && $terms[0] instanceof WP_Term ) {
				$term = $terms[0];
			}
		}
		$crumbs = array(
			array( 'name' => __( 'Главная', 'tolstenko-theme' ), 'url' => home_url( '/' ) ),
			array( 'name' => __( 'Блог', 'tolstenko-theme' ), 'url' => $blog_url ),
		);
		if ( $term instanceof WP_Term ) {
			$term_link = get_term_link( $term );
			if ( is_string( $term_link ) && $term_link !== '' ) {
				$crumbs[] = array( 'name' => $term->name, 'url' => $term_link );
			}
		}
		$crumbs[] = array( 'name' => get_the_title( $post ), 'url' => $page_url );
		tolstenko_schema_replace_breadcrumbs( $graph, $page_index, $crumbs );

		return $graph;
	}

	// Блог /blog/ и рубрики блога: CollectionPage + ItemList.
	if ( is_page( 'blog' ) || is_tax( 'blog_cat' ) ) {
		$is_cat = is_tax( 'blog_cat' );
		$term   = $is_cat ? get_queried_object() : null;
		if ( $is_cat && ! ( $term instanceof WP_Term ) ) {
			return $graph;
		}

		if ( $is_cat ) {
			$name = $term->name;
			$desc = tolstenko_schema_term_description( $term, '' );
		} else {
			$blog_page = get_page_by_path( 'blog' );
			$name      = $blog_page instanceof WP_Post ? tolstenko_schema_plain_text( get_the_title( $blog_page ) ) : '';
			if ( $name === '' ) {
				$name = __( 'Блог', 'tolstenko-theme' );
			}
			$desc = $blog_page instanceof WP_Post
				? tolstenko_schema_post_description( $blog_page->ID )
				: '';
		}

		$graph[ $page_index ]['@type'] = 'CollectionPage';
		$graph[ $page_index ]['name']  = $name;
		if ( $desc !== '' ) {
			$graph[ $page_index ]['description'] = $desc;
		}
		$graph[ $page_index ]['url']        = $page_url;
		$graph[ $page_index ]['inLanguage'] = get_bloginfo( 'language' );
		$graph[ $page_index ]['isPartOf']   = array( '@id' => $website_id );
		$graph[ $page_index ]['about']      = array( '@id' => $org_id );

		$items = tolstenko_schema_blog_list_items( $is_cat ? $term : null );
		if ( ! empty( $items ) ) {
			$list_id = $page_id . '#itemlist';
			tolstenko_schema_upsert_node(
				$graph,
				array(
					'@type'           => 'ItemList',
					'@id'             => $list_id,
					'name'            => $is_cat
						? sprintf( __( 'Статьи блога: %s', 'tolstenko-theme' ), $name )
						: __( 'Статьи блога', 'tolstenko-theme' ),
					'itemListOrder'   => 'https://schema.org/ItemListOrderAscending',
					'numberOfItems'   => count( $items ),
					'itemListElement' => $items,
				)
			);
			$graph[ $page_index ]['mainEntity'] = array( '@id' => $list_id );
		}

		if ( $is_cat ) {
			$blog_url = tolstenko_schema_listing_url( 'blog' );
			tolstenko_schema_replace_breadcrumbs(
				$graph,
				$page_index,
				array(
					array( 'name' => __( 'Главная', 'tolstenko-theme' ), 'url' => home_url( '/' ) ),
					array( 'name' => __( 'Блог', 'tolstenko-theme' ), 'url' => $blog_url ),
					array( 'name' => $term->name, 'url' => $page_url ),
				)
			);
		}

		return $graph;
	}

	// Страница одной услуги: WebPage + Service + Offer + BreadcrumbList.
	if ( is_singular( 'service' ) ) {
		$post = get_queried_object();
		if ( ! ( $post instanceof WP_Post ) ) {
			return $graph;
		}
		$post_id = (int) $post->ID;
		$card    = function_exists( 'tolstenko_get_service_card_data' )
			? tolstenko_get_service_card_data( $post_id )
			: array();

		$title = tolstenko_schema_plain_text( get_the_title( $post ) );
		$desc  = isset( $card['description'] ) ? tolstenko_schema_plain_text( $card['description'] ) : '';
		if ( $desc === '' ) {
			$desc = tolstenko_schema_post_description( $post_id );
		}

		$term = function_exists( 'tolstenko_get_primary_term' )
			? tolstenko_get_primary_term( $post, 'service_category' )
			: null;
		if ( ! ( $term instanceof WP_Term ) ) {
			$terms = get_the_terms( $post_id, 'service_category' );
			if ( is_array( $terms ) && ! empty( $terms ) && $terms[0] instanceof WP_Term ) {
				$term = $terms[0];
			}
		}
		$service_type = ( $term instanceof WP_Term && $term->name !== '' ) ? $term->name : $title;

		$service_id = $page_id . '#service';
		$service    = array(
			'@type'            => 'Service',
			'@id'              => $service_id,
			'name'             => $title,
			'serviceType'      => $service_type,
			'url'              => $page_url,
			'provider'         => array( '@id' => $professional_id ),
			'mainEntityOfPage' => array( '@id' => $page_id ),
		);
		if ( $desc !== '' ) {
			$service['description'] = $desc;
		}
		$image = get_the_post_thumbnail_url( $post_id, 'full' );
		if ( is_string( $image ) && $image !== '' ) {
			$service['image'] = esc_url_raw( $image );
		}

		$price = isset( $card['price_from'] ) ? tolstenko_schema_price_value( $card['price_from'] ) : 0;
		$offer_id = '';
		if ( $price > 0 ) {
			$offer_id = $page_id . '#offer';
			$service['offers'] = array( '@id' => $offer_id );
		}
		tolstenko_schema_upsert_node( $graph, $service );

		if ( $offer_id !== '' ) {
			tolstenko_schema_upsert_node(
				$graph,
				array(
					'@type'       => 'Offer',
					'@id'         => $offer_id,
					'url'         => $page_url,
					'price'       => (string) $price,
					'priceCurrency' => 'RUB',
					'seller'      => array( '@id' => $org_id ),
					'itemOffered' => array( '@id' => $service_id ),
				)
			);
		}

		$graph[ $page_index ]['mainEntity'] = array( '@id' => $service_id );
		if ( empty( $graph[ $page_index ]['description'] ) && $desc !== '' ) {
			$graph[ $page_index ]['description'] = $desc;
		}

		$crumbs = array(
			array( 'name' => __( 'Главная', 'tolstenko-theme' ), 'url' => home_url( '/' ) ),
			array( 'name' => __( 'Услуги', 'tolstenko-theme' ), 'url' => tolstenko_schema_listing_url( 'services' ) ),
		);
		if ( $term instanceof WP_Term ) {
			$term_link = get_term_link( $term );
			if ( is_string( $term_link ) && $term_link !== '' ) {
				$crumbs[] = array( 'name' => $term->name, 'url' => $term_link );
			}
		}
		$crumbs[] = array( 'name' => get_the_title( $post ), 'url' => $page_url );
		tolstenko_schema_replace_breadcrumbs( $graph, $page_index, $crumbs );

		return $graph;
	}

	// Страница /services/: CollectionPage + ItemList услуг.
	if ( is_page( 'services' ) ) {
		$services_page = get_page_by_path( 'services' );
		$name          = $services_page instanceof WP_Post ? tolstenko_schema_plain_text( get_the_title( $services_page ) ) : '';
		if ( $name === '' ) {
			$name = __( 'Услуги', 'tolstenko-theme' );
		}
		$desc = $services_page instanceof WP_Post
			? tolstenko_schema_post_description( $services_page->ID )
			: '';

		$graph[ $page_index ]['@type'] = 'CollectionPage';
		$graph[ $page_index ]['name']  = $name;
		if ( $desc !== '' ) {
			$graph[ $page_index ]['description'] = $desc;
		}
		$graph[ $page_index ]['url']        = $page_url;
		$graph[ $page_index ]['inLanguage'] = get_bloginfo( 'language' );
		$graph[ $page_index ]['isPartOf']   = array( '@id' => $website_id );
		$graph[ $page_index ]['about']      = array( '@id' => $org_id );

		$items = tolstenko_schema_service_list_items( null, $org_id );
		if ( ! empty( $items ) ) {
			$list_id = $page_id . '#itemlist';
			tolstenko_schema_upsert_node(
				$graph,
				array(
					'@type'           => 'ItemList',
					'@id'             => $list_id,
					'name'            => sprintf( __( 'Услуги %s', 'tolstenko-theme' ), $org_data['name'] ),
					'itemListOrder'   => 'https://schema.org/ItemListOrderAscending',
					'numberOfItems'   => count( $items ),
					'itemListElement' => $items,
				)
			);
			$graph[ $page_index ]['mainEntity'] = array( '@id' => $list_id );
		}

		return $graph;
	}

	// Рубрика услуг /services/{cat}/: CollectionPage + ItemList услуг (если они есть).
	if ( is_tax( 'service_category' ) ) {
		$term = get_queried_object();
		if ( ! ( $term instanceof WP_Term ) ) {
			return $graph;
		}

		$desc = tolstenko_schema_term_description( $term, '' );
		if ( $desc === '' && function_exists( 'tolstenko_sc_get_hub_description_html' ) ) {
			$hub_html = tolstenko_sc_get_hub_description_html( $term );
			if ( is_string( $hub_html ) && trim( $hub_html ) !== '' ) {
				$desc = tolstenko_schema_plain_text( $hub_html );
			}
		}

		$graph[ $page_index ]['@type'] = 'CollectionPage';
		$graph[ $page_index ]['name']  = $term->name;
		if ( $desc !== '' ) {
			$graph[ $page_index ]['description'] = $desc;
		}
		$graph[ $page_index ]['url']        = $page_url;
		$graph[ $page_index ]['inLanguage'] = get_bloginfo( 'language' );
		$graph[ $page_index ]['isPartOf']   = array( '@id' => $website_id );
		$graph[ $page_index ]['about']      = array( '@id' => $org_id );

		$items = tolstenko_schema_service_list_items( $term, $org_id );
		if ( ! empty( $items ) ) {
			$list_id = $page_id . '#itemlist';
			tolstenko_schema_upsert_node(
				$graph,
				array(
					'@type'           => 'ItemList',
					'@id'             => $list_id,
					'name'            => sprintf( __( 'Услуги: %s', 'tolstenko-theme' ), $term->name ),
					'itemListOrder'   => 'https://schema.org/ItemListOrderAscending',
					'numberOfItems'   => count( $items ),
					'itemListElement' => $items,
				)
			);
			$graph[ $page_index ]['mainEntity'] = array( '@id' => $list_id );
		}

		tolstenko_schema_replace_breadcrumbs(
			$graph,
			$page_index,
			array(
				array( 'name' => __( 'Главная', 'tolstenko-theme' ), 'url' => home_url( '/' ) ),
				array( 'name' => __( 'Услуги', 'tolstenko-theme' ), 'url' => tolstenko_schema_listing_url( 'services' ) ),
				array( 'name' => $term->name, 'url' => $page_url ),
			)
		);

		return $graph;
	}

	return $graph;
}
add_filter( 'wpseo_schema_graph', 'tolstenko_schema_extend_graph', 10, 2 );

/**
 * На страницах 404 JSON-LD не выводится.
 *
 * @param mixed $output Значение фильтра Yoast.
 * @return mixed
 */
function tolstenko_schema_disable_on_404( $output ) {
	return is_404() ? false : $output;
}
add_filter( 'wpseo_json_ld_output', 'tolstenko_schema_disable_on_404', 10 );
