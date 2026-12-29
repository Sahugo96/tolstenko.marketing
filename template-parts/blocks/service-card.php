<?php
/**
 * Карточка услуги (слайд секции «Слайдер услуг»).
 * Перед вызовом: set_query_var( 'tolstenko_service_post', $post ).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post = get_query_var( 'tolstenko_service_post' );
$override = get_query_var( 'tolstenko_service_card_override', null );
$override = is_array( $override ) ? $override : null;

if ( null === $override && ( ! $post instanceof WP_Post || $post->post_type !== 'service' ) ) {
	return;
}

$post_id = null !== $override ? 0 : (int) $post->ID;
if ( null !== $override ) {
	$data = $override;
} else {
	$data = function_exists( 'tolstenko_get_service_card_data' )
		? tolstenko_get_service_card_data( $post_id )
		: array();
}

$title         = (string) ( $data['title'] ?? get_the_title( $post ) );
$description   = (string) ( $data['description'] ?? '' );
$price_from    = (string) ( $data['price_from'] ?? '' );
$price_old     = (string) ( $data['price_old'] ?? '' );
$is_hit        = ! empty( $data['is_hit'] );
$discount      = (string) ( $data['discount'] ?? '' );
$tag_name      = (string) ( $data['tag_name'] ?? '' );
$link          = (string) ( $data['link'] ?? '' );
$btn_url       = (string) ( $data['btn_url'] ?? '' );
if ( $btn_url === '' ) {
	$btn_url = $link;
}
$image_id      = (int) ( $data['image_id'] ?? 0 );
$image_url     = (string) ( $data['image_url'] ?? '' );
$image_alt     = (string) ( $data['image_alt'] ?? $title );
$extra_class   = (string) get_query_var( 'tolstenko_service_card_class', 'service-section__item service-card swiper-slide' );

if ( null === $override ) {
	if ( $image_url === '' ) {
		$image_url = (string) get_the_post_thumbnail_url( $post_id, 'large' );
	}
	if ( $image_id <= 0 ) {
		$image_id = (int) get_post_thumbnail_id( $post_id );
	}
}
$has_thumb = ( $image_url !== '' );

// Проверяем ИМЕННО то, что выводит the_content() для поста карточки.
$has_content = false;
if ( null !== $override ) {
	// override-карточка не привязана к записи — контента у неё нет по определению,
	// решаем по наличию link/btn_url, как было раньше.
	$has_content = true;
} elseif ( $post instanceof WP_Post ) {
	global $post;
	$__orig = $post;
	$post   = get_query_var( 'tolstenko_service_post' );
	setup_postdata( $post );

	ob_start();
	the_content();
	$__rendered = ob_get_clean();

	wp_reset_postdata();
	$post = $__orig;

	$has_content = trim( $__rendered ) !== '';
}
?>
<article class="<?php echo esc_attr( $extra_class ); ?>">

	<?php if ( $has_content ) : ?>
		<a class="service-card__image<?php echo $has_thumb ? '' : ' service-card__image--placeholder'; ?>" href="<?php echo esc_url( $link ); ?>">
	<?php else : ?>
		<div class="service-card__image<?php echo $has_thumb ? '' : ' service-card__image--placeholder'; ?>">
	<?php endif; ?>

		<?php if ( $has_thumb ) : ?>
			<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" loading="lazy">
		<?php else : ?>
			<?php echo tolstenko_get_card_placeholder_image_html( 'large', $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>

		<?php if ( $tag_name !== '' ) : ?>
			<span class="service-card__tag caption-8-10"><?php echo esc_html( $tag_name ); ?></span>
		<?php endif; ?>
		
		<?php if ( $is_hit ) : ?>
			<span class="service-card__hit caption-8-10">
				<?php esc_html_e( 'хит', 'tolstenko-theme' ); ?>
				<?php if ( $is_hit && $discount !== '' ) : ?>
					<span><?php echo esc_html( $discount ); ?>%</span>
				<?php endif; ?>
			</span>
		<?php endif; ?>

	<?php if ( $has_content ) : ?>
		</a>
	<?php else : ?>
		</div>
	<?php endif; ?>

	<div class="service-card__wrapper">

		<?php if ( $has_content ) : ?>
			<a class="service-card__title line-caps-bold-16-15" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $title ); ?></a>
		<?php else : ?>
			<span class="service-card__title line-caps-bold-16-15"><?php echo esc_html( $title ); ?></span>
		<?php endif; ?>

		<?php if ( $description !== '' ) : ?>
			<div class="service-card__text line-13-15"><?php echo tolstenko_kses_html( $description ); ?></div>
		<?php endif; ?>

		<?php if ( $price_from !== '' ) : ?>
			<div class="service-card__cost line-caps-bold-16-15">
				<?php
				printf(
					/* translators: %s: price from */
					esc_html__( 'Цена от %s₽', 'tolstenko-theme' ),
					esc_html( $price_from )
				);
				?>
				<?php if ( $price_old !== '' ) : ?>
					<span><?php echo esc_html( $price_old ); ?>₽</span>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="service-card__btns">
		<?php if ( $has_content ) : ?>
			<a class="service-card__btn default-btn" href="<?php echo esc_url( $btn_url ); ?>">
				<?php esc_html_e( 'Подробнее', 'tolstenko-theme' ); ?>
			</a>
		<?php endif; ?>
		<a class="service-card__btn default-btn" href="#modal">
			<?php esc_html_e( 'Консультация', 'tolstenko-theme' ); ?>
		</a>
	</div>
</article>