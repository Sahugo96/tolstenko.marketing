<?php
/**
 * Описание категории услуг (хабовая страница service_category) в контейнере контента.
 * Выводится над секцией «FAQ» из стандартного поля «Описание» термина service_category.
 * Свёрнуто по высоте с затемнением снизу и кнопкой «Читать полностью» / «Свернуть»
 * (логика в assets/js/script.js, стили — modules/_hub-description.scss).
 *
 * @var array $args {
 *   @type string  $description_html Отформатированный HTML описания.
 *   @type WP_Term $term             Текущий термин категории услуг.
 *   @type bool    $collapsible      Сворачивать по высоте с кнопкой.
 *   @type string  $more_text        Текст кнопки раскрытия.
 *   @type string  $less_text        Текст кнопки сворачивания.
 * }
 *
 * @package tolstenko-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$description_html = isset( $args['description_html'] ) ? (string) $args['description_html'] : '';
if ( '' === $description_html && function_exists( 'tolstenko_sc_get_hub_description_html' ) ) {
	$term             = isset( $args['term'] ) && $args['term'] instanceof WP_Term ? $args['term'] : null;
	$description_html = tolstenko_sc_get_hub_description_html( $term );
}

$has_text  = trim( wp_strip_all_tags( $description_html, true ) ) !== '';
$has_media = (bool) preg_match( '/<(?:img|iframe|video|figure|svg)\b/i', $description_html );
if ( ! $has_text && ! $has_media ) {
	return;
}

$collapsible = array_key_exists( 'collapsible', $args ) ? (bool) $args['collapsible'] : true;
$more_text   = isset( $args['more_text'] ) && trim( (string) $args['more_text'] ) !== ''
	? trim( (string) $args['more_text'] )
	: __( 'Читать полностью', 'tolstenko-theme' );
$less_text   = isset( $args['less_text'] ) && trim( (string) $args['less_text'] ) !== ''
	? trim( (string) $args['less_text'] )
	: __( 'Свернуть', 'tolstenko-theme' );
$body_id     = $collapsible ? 'hub-desc-body-' . ( function_exists( 'wp_unique_id' ) ? wp_unique_id() : uniqid() ) : '';
?>
<section class="single-blog single-blog--hub-description section">
	<div class="container">
		<div class="single-blog__content-blocks">
			<?php if ( $collapsible ) : ?>
				<div class="single-blog__hub-wrap" data-hub-desc-wrap>
					<div class="single-blog__content-contents redactor" id="<?php echo esc_attr( $body_id ); ?>" data-hub-desc-body>
						<?php echo $description_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses in tolstenko_sc_get_hub_description_html(). ?>
					</div>
					<button type="button" class="more-btn single-blog__hub-more" data-hub-desc-more aria-expanded="false" aria-controls="<?php echo esc_attr( $body_id ); ?>">
						<span class="seo-section__more-text"><?php echo esc_html( $more_text ); ?></span>
						<span class="seo-section__more-text-hidden" hidden><?php echo esc_html( $less_text ); ?></span>
						<svg viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
							<path d="M11.25 6.25L7.94194 9.55806C7.69786 9.80214 7.30214 9.80214 7.05806 9.55806L3.75 6.25" stroke-linecap="round" />
						</svg>
					</button>
				</div>
			<?php else : ?>
				<div class="single-blog__content-contents redactor">
					<?php echo $description_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses in tolstenko_sc_get_hub_description_html(). ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
