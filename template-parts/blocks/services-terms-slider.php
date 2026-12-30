<?php
/**
 * Блок «Слайдер рубрик услуг»: заголовок, текст, фильтр по рубрикам service_category, слайдер.
 * На вкладке «Все решения» — карточки рубрик (service-term-card.php, данные из терм-меты),
 * при выборе рубрики — услуги этой рубрики (service-card.php).
 * Фильтр — REST /tolstenko/v1/filter-posts (card=service_term / card=service).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$block_attrs = get_query_var( 'tolstenko_block_attributes', array() );
if ( ! is_array( $block_attrs ) ) {
	$block_attrs = array();
}

$defaults = function_exists( 'tolstenko_get_block_defaults' ) ? tolstenko_get_block_defaults( 'services_terms_slider' ) : array();
if ( ! is_array( $defaults ) ) {
	$defaults = array();
}

$subtitle = function_exists( 'tolstenko_block_section_subtitle' )
	? tolstenko_block_section_subtitle( $block_attrs, $defaults, 'block_services_terms_slider_subtitle', 'subtitle' )
	: '';

$title = '';
if ( isset( $block_attrs['block_services_terms_slider_title'] ) && trim( (string) $block_attrs['block_services_terms_slider_title'] ) !== '' ) {
	$title = (string) $block_attrs['block_services_terms_slider_title'];
} elseif ( ! empty( $defaults['title'] ) ) {
	$title = (string) $defaults['title'];
}

$text = '';
if ( isset( $block_attrs['block_services_terms_slider_text'] ) && trim( (string) $block_attrs['block_services_terms_slider_text'] ) !== '' ) {
	$text = (string) $block_attrs['block_services_terms_slider_text'];
} elseif ( ! empty( $defaults['text'] ) ) {
	$text = (string) $defaults['text'];
}

$title_tag = function_exists( 'tolstenko_normalize_heading_tag' )
	? tolstenko_normalize_heading_tag( $block_attrs['block_services_terms_slider_title_tag'] ?? 'h2', 'h2' )
	: 'h2';

$posts_per_page = isset( $block_attrs['block_services_terms_slider_posts_per_page'] )
	? (int) $block_attrs['block_services_terms_slider_posts_per_page']
	: ( isset( $defaults['posts_per_page'] ) ? (int) $defaults['posts_per_page'] : 6 );
if ( $posts_per_page === 0 ) {
	$posts_per_page = 6;
}

$section_id = 'services_terms_slider_' . wp_unique_id();
$taxonomy   = 'service_category';
$post_type  = 'service';
$card       = 'service';
$term_card  = 'service_term';

$categories_with_posts = function_exists( 'tolstenko_get_filter_top_level_terms' )
	? tolstenko_get_filter_top_level_terms( $taxonomy )
	: array();

$items_html = function_exists( 'tolstenko_render_service_terms_slider_payload' )
	? tolstenko_render_service_terms_slider_payload(
		array(
			'taxonomy' => $taxonomy,
		)
	)
	: array();
$items_html = is_array( $items_html ) ? (string) ( $items_html['html'] ?? '' ) : '';

if ( $title === '' && $subtitle === '' && $text === '' && $items_html === '' && empty( $categories_with_posts ) ) {
	return;
}
?>
<section id="services-terms-slider"
	class="service-section service-section--slider service-section--terms section"
	data-tolstenko-filter
	data-section-id="<?php echo esc_attr( $section_id ); ?>"
	data-taxonomy="<?php echo esc_attr( $taxonomy ); ?>"
	data-post-type="<?php echo esc_attr( $post_type ); ?>"
	data-posts-per-page="<?php echo esc_attr( (string) $posts_per_page ); ?>"
	data-card="<?php echo esc_attr( $card ); ?>"
	data-term-card="<?php echo esc_attr( $term_card ); ?>"
>
	<div class="container">
		<div class="service-section__top section-top">
			<?php if ( $subtitle !== '' ) : ?>
				<p class="section-subtitle"><?php echo tolstenko_kses_html( $subtitle ); ?></p>
			<?php endif; ?>
			<?php if ( $title !== '' ) : ?>
				<<?php echo esc_attr( $title_tag ); ?> class="service-section__title h2"><?php echo tolstenko_kses_html( $title ); ?></<?php echo esc_attr( $title_tag ); ?>>
			<?php endif; ?>
			<?php if ( $text !== '' ) : ?>
				<p class="service-section__text paragraph-15-15"><?php echo tolstenko_kses_html( $text ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $categories_with_posts ) ) : ?>
			<div class="service-section__filter filter filter--slider">
				<div class="filter__form swiper">
					<div class="swiper-wrapper">
						<label class="filter__radio swiper-slide">
							<input
								type="radio"
								name="<?php echo esc_attr( $section_id ); ?>_category"
								value=""
								data-section-id="<?php echo esc_attr( $section_id ); ?>"
								class="tolstenko-filter-radio"
								checked
							>
							<span class="filter__label"><?php esc_html_e( 'Все решения', 'tolstenko-theme' ); ?></span>
						</label>
						<?php foreach ( $categories_with_posts as $cat ) : ?>
							<label class="filter__radio swiper-slide">
								<input
									type="radio"
									name="<?php echo esc_attr( $section_id ); ?>_category"
									value="<?php echo esc_attr( $cat->slug ); ?>"
									data-section-id="<?php echo esc_attr( $section_id ); ?>"
									class="tolstenko-filter-radio"
								>
								<span class="filter__label"><?php echo esc_html( $cat->name ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</div>
				<?php get_template_part( 'template-parts/filter-arrows' ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $items_html !== '' ) : ?>
			<div
				class="service-section__splide splide is-overflow"
				id="<?php echo esc_attr( $section_id ); ?>-container"
				aria-label="<?php esc_attr_e( 'Рубрики услуг', 'tolstenko-theme' ); ?>"
			>
				<div class="splide__track swiper">
					<div
						class="service-section__splide-list swiper-wrapper"
						data-tolstenko-filter-container
					>
						<?php echo $items_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped card templates. ?>
					</div>
				</div>

				<div class="splide__bottom">
					<div class="swiper-pagination splide__pagination"></div>

					<div class="splide__arrows splide__arrows--ltr">
						<button class="splide__arrow splide__arrow--prev" type="button" aria-label="<?php esc_attr_e( 'Назад', 'tolstenko-theme' ); ?>">
							<svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
								<path d="M15.8332 10H4.99987M9.16654 5L4.7558 9.41074C4.43036 9.73618 4.43036 10.2638 4.7558 10.5893L9.16654 15" stroke-width="2" stroke-linecap="round" />
							</svg>
						</button>

						<button class="splide__arrow splide__arrow--next" type="button" aria-label="<?php esc_attr_e( 'Вперёд', 'tolstenko-theme' ); ?>">
							<svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
								<path d="M15.8332 10H4.99987M9.16654 5L4.7558 9.41074C4.43036 9.73618 4.43036 10.2638 4.7558 10.5893L9.16654 15" stroke-width="2" stroke-linecap="round" />
							</svg>
						</button>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
set_query_var( 'tolstenko_service_post', null );
set_query_var( 'tolstenko_service_term', null );
set_query_var( 'tolstenko_service_card_class', '' );
set_query_var( 'tolstenko_service_term_card_class', '' );
set_query_var( 'tolstenko_service_card_selected_category', '' );
