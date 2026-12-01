<?php
/**
 * Карточка кейса (слайд секции «Кейсы»).
 * Перед вызовом: set_query_var( 'tolstenko_case_post', $post ).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post = get_query_var( 'tolstenko_case_post' );
$override = get_query_var( 'tolstenko_case_card_override', null );
$override = is_array( $override ) ? $override : null;

// Кастомная карточка из дефолтов блока (без привязки к записи «кейс»).
if ( null === $override && ( ! $post instanceof WP_Post || $post->post_type !== 'case' ) ) {
	return;
}

$post_id = null !== $override ? 0 : (int) $post->ID;
$data    = array();
if ( null !== $override ) {
	$data = $override;
} elseif ( function_exists( 'tolstenko_get_case_card_data' ) ) {
	$data = tolstenko_get_case_card_data( $post_id );
}

$title       = (string) ( $data['title'] ?? get_the_title( $post ) );
$text        = (string) ( $data['text'] ?? '' );
$items       = is_array( $data['items'] ?? null ) ? $data['items'] : array();
$image_url   = (string) ( $data['image_url'] ?? '' );
$image_alt   = (string) ( $data['image_alt'] ?? $title );
$service_url = (string) ( $data['service_url'] ?? '' );
$link        = (string) ( $data['link'] ?? '' );
$btn_url     = (string) ( $data['btn_url'] ?? '' );
if ( $btn_url === '' ) {
	$btn_url = $link;
}
$extra_class      = (string) get_query_var( 'tolstenko_case_card_class', 'case-section__item case-card fade-in-element splide__slide swiper-slide' );
$has_btns         = ( $btn_url !== '' || $service_url !== '' );
$is_placeholder   = ( $image_url === '' );
if ( $is_placeholder ) {
	$image_url = tolstenko_get_card_placeholder_image_url( 'large' );
	$image_alt = $title;
}
?>
<article class="<?php echo esc_attr( $extra_class ); ?>">
	<a class="case-card__image<?php echo $is_placeholder ? ' case-card__image--placeholder' : ''; ?>" href="<?php echo esc_url( $link ); ?>">
		<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" loading="lazy">
	</a>

	<div class="case-card__wrapper">
		<?php if ( $title !== '' ) : ?>
			<a class="case-card__title" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $title ); ?></a>
		<?php endif; ?>

		<?php if ( $text !== '' ) : ?>
			<div class="case-card__text paragraph-15-15"><?php echo tolstenko_kses_html( $text ); ?></div>
		<?php endif; ?>

		<?php if ( ! empty( $items ) ) : ?>
			<div class="case-card__list">
				<?php foreach ( $items as $item ) : ?>
					<div class="case-card__list-item">
						<?php if ( ! empty( $item['value'] ) ) : ?>
							<span class="case-card__list-value"><?php echo esc_html( (string) $item['value'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $item['text'] ) ) : ?>
							<span class="case-card__list-text line-13-15"><?php echo esc_html( (string) $item['text'] ); ?></span>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $has_btns ) : ?>
			<div class="case-card__btns">
				<?php if ( $btn_url !== '' ) : ?>
					<a class="case-card__btn case-card__btn--transparent default-btn" href="<?php echo esc_url( $btn_url ); ?>">
						<?php esc_html_e( 'Разобрать кейс', 'tolstenko-theme' ); ?>
					</a>
				<?php endif; ?>
				<?php if ( $service_url !== '' ) : ?>
					<a class="case-card__btn case-card__btn--service default-btn" href="<?php echo esc_url( $service_url ); ?>">
						<?php esc_html_e( 'Подробнее об услуге', 'tolstenko-theme' ); ?>
						<svg viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
							<path d="M4.16675 10H15.0001M10.8334 5L15.2442 9.41074C15.5696 9.73618 15.5696 10.2638 15.2442 10.5893L10.8334 15" stroke-width="2" stroke-linecap="round" />
						</svg>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</article>
