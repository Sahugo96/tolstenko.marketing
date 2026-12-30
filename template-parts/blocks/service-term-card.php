<?php
/**
 * Карточка рубрики услуг для «Слайдера рубрик услуг».
 * Разметка и классы — как у service-card.php (стили Tolstenko),
 * данные — из терм-меты рубрики (вкладка «Карточка рубрики»).
 *
 * Перед вызовом: set_query_var( 'tolstenko_service_term', $term ).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$term = get_query_var( 'tolstenko_service_term' );
if ( ! $term instanceof WP_Term ) {
	return;
}

$card = function_exists( 'tolstenko_get_service_term_card_data' )
	? tolstenko_get_service_term_card_data( $term )
	: array();
if ( empty( $card ) ) {
	return;
}

$title        = (string) ( $card['title'] ?? $term->name );
$text         = (string) ( $card['text'] ?? '' );
$price        = trim( (string) ( $card['price'] ?? '' ) );
$price_prefix = ! empty( $card['has_price_prefix'] )
	? trim( (string) ( $card['price_prefix'] ?? '' ) )
	: '';
if ( $price !== '' && $price_prefix === '' ) {
	$price_prefix = 'от';
}
$link         = (string) ( $card['link'] ?? '' );
$consult_url  = (string) ( $card['consult_url'] ?? '' );
if ( $consult_url === '' ) {
	$consult_url = '#modal';
}
$image_id     = (int) ( $card['image_id'] ?? 0 );
$image_url    = $image_id ? (string) wp_get_attachment_image_url( $image_id, 'medium_large' ) : '';
$has_thumb    = ( $image_url !== '' );
$extra_class  = (string) get_query_var( 'tolstenko_service_term_card_class', 'service-section__item service-card swiper-slide' );
if ( trim( $extra_class ) === '' ) {
	$extra_class = 'service-section__item service-card swiper-slide';
}
?>
<article class="<?php echo esc_attr( $extra_class ); ?>">

	<a class="service-card__image<?php echo $has_thumb ? '' : ' service-card__image--placeholder'; ?>" href="<?php echo esc_url( $link ); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( $has_thumb ) : ?>
			<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy">
		<?php else : ?>
			<?php echo tolstenko_get_card_placeholder_image_html( 'large', $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
	</a>

	<div class="service-card__wrapper">
		<a class="service-card__title line-caps-bold-16-15" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $title ); ?></a>

		<?php if ( $text !== '' ) : ?>
			<div class="service-card__text line-13-15"><?php echo tolstenko_kses_html( $text ); ?></div>
		<?php endif; ?>

		<?php if ( $price !== '' || $price_prefix !== '' ) : ?>
			<div class="service-card__cost line-caps-bold-16-15">
				<?php
				echo esc_html(
					trim( $price_prefix . ( $price_prefix !== '' && $price !== '' ? ' ' : '' ) . $price )
				);
				?>
			</div>
		<?php endif; ?>
	</div>

	<div class="service-card__btns">
		<a class="service-card__btn default-btn" href="<?php echo esc_url( $link ); ?>">
			<?php esc_html_e( 'Подробнее', 'tolstenko-theme' ); ?>
		</a>
		<a class="service-card__btn default-btn" href="<?php echo esc_url( $consult_url ); ?>">
			<?php esc_html_e( 'Консультация', 'tolstenko-theme' ); ?>
		</a>
	</div>
</article>
