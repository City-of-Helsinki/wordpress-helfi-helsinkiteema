<?php

/**
 * @since 4.37.0
 */
function helsinki_feedback_buttons() {
    helsinki_deprecation_notice(
		__FUNCTION__,
		'integrations/askem.php'
	);
}

/**
 * @since 4.37.0
 */
function helsinki_feedback_buttons_body_class( $classes ) {
	helsinki_deprecation_notice(
		__FUNCTION__,
		'integrations/askem.php'
	);

	return $classes;
}

/**
 * @since 4.39.0
 */
if ( ! function_exists('helsinki_comments') ) {
	function helsinki_comments() {
		helsinki_deprecation_notice( __FUNCTION__, 'your own template' );
	}
}

if ( ! function_exists('helsinki_comment_form') ) {
	function helsinki_comment_form() {
		helsinki_deprecation_notice( __FUNCTION__, 'your own template' );
	}
}

if ( ! function_exists('helsinki_single_comment') ) {
	function helsinki_single_comment( $comment, $args, $depth ) {
		helsinki_deprecation_notice( __FUNCTION__, 'your own template' );
	}
}

function helsinki_remove_recent_comments_widget_styles() {
    helsinki_deprecation_notice( __FUNCTION__, 'nothing' );
}

/**
 * @since 4.41.0
 */
function helsinki_customizer_inline_styles(): string {
	helsinki_deprecation_notice( __FUNCTION__, 'your own solution' );

	return '';
}

function helsinki_customizer_media_query(): string {
    helsinki_deprecation_notice( __FUNCTION__, 'your own solution' );

	return '';
}

/**
 * @since 5.1.0
 */
function helsinki_hero_layout_style_meta( int $id ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Setup\Context\View_Factory' );

	return null;
}

function helsinki_legacy_hero_layout_full_meta( int $id ): bool {
	helsinki_deprecation_notice( __FUNCTION__, 'Setup\Context\View_Factory' );

	return false;
}

function helsinki_disable_page_hero_meta( int $id ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Setup\Context\View_Factory' );

	return null;
}

function helsinki_hero_is_disabled( int $id = 0 ): bool {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Hooks' );

	return false;
}

function helsinki_hero_has_background_image( int $id = 0 ): bool {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Hooks' );

	return false;
}

function helsinki_hero_has_diagonal( int $id = 0 ): bool {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Hooks' );

	return false;
}

function helsinki_hero_has_image_below( int $id = 0 ): bool {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Hooks' );

	return false;
}

function helsinki_hero_layout_style( int $id = 0 ): string {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Hooks' );

	return '';
}

function helsinki_hero_thumbnail_has_caption( int $id = 0 ): bool {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );

	return false;
}

function helsinki_hero_styles(): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_image_styles(): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_image_mobile_styles(): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_background_image( $styles ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );

	return $styles;
}

function helsinki_hero_body_class( array $classes ): array {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Hooks' );

	return $classes;
}

function helsinki_hero_container_classes( string $default = '' ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero(): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_image( array $args = array() ): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_image_element(): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_image_caption(): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_image_mobile( array $args = array() ): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_image_mobile_element(): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_content( array $args = array() ): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_title( array $args = array() ): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_excerpt( array $args = array() ): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_buttons(): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_koros( array $args = array() ): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_koros_mobile( array $args = array() ): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_determine_koros_name( $name, string $type, string $id ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Hooks' );

	return $name;
}

function helsinki_determine_koros_flip( bool $flipped, string $type, string $id ): bool {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Hooks' );

	return $flipped;
}

function helsinki_hero_overlay_diagonal(): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_decoration_arrow(): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_actions(): void {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}
