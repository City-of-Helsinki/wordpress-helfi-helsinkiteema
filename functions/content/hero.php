<?php

/**
  * Configuration
  */
function helsinki_hero_layout_style_meta( int $id ) {
	return get_post_meta( $id, 'hero_layout_style', true );
}

function helsinki_legacy_hero_layout_full_meta( int $id ) {
	if (
		! helsinki_hero_layout_style_meta( $id ) &&
		get_post_meta( $id, 'hero_layout_full', true )
	) {
		return true;
	}
	return false;
}

function helsinki_disable_page_hero_meta( int $id ) {
	return get_post_meta( $id, 'disable_page_hero', true );
}

function helsinki_hero_is_disabled( int $id = 0 ) {
	if ( ! $id ) {
		$id = get_queried_object_id();
	}
	return helsinki_disable_page_hero_meta( $id ) ? true : false;
}

function helsinki_hero_has_background_image( int $id = 0 ) {
	if ( ! $id ) {
		$id = get_the_ID();
	}

	$legacy = helsinki_legacy_hero_layout_full_meta( $id );
	if ( $legacy ) {
		return true;
	}

	return helsinki_is_landing_page()
		&& 'background-image' === helsinki_hero_layout_style_meta( $id );
}

function helsinki_hero_has_diagonal( int $id = 0 ) {
	if ( ! $id ) {
		$id = get_the_ID();
	}
	return 'diagonal' === helsinki_hero_layout_style_meta( $id );
}

function helsinki_hero_has_image_below( int $id = 0 ) {
	if ( ! $id ) {
		$id = get_the_ID();
	}
	return 'image-below' === helsinki_hero_layout_style_meta( $id );
}

function helsinki_hero_layout_style( int $id = 0 ) {
	if ( ! $id ) {
		$id = get_the_ID();
	}

	$style = '';

	if ( helsinki_id_is_front_page( $id ) || helsinki_is_landing_page() ) {
		$layout = helsinki_hero_layout_style_meta( $id );
		if ( $layout ) {
			$style = $layout;
		}

		$legacy = helsinki_legacy_hero_layout_full_meta( $id );
		if ( $legacy ) {
			$style = 'background-image';
		}

		if ( ! $style ) {
			$style = apply_filters( 'helsinki_hero_layout_style_default', 'image-left' );
		}
	} else if ( is_page() || is_archive() || is_home() ) {
		$style = 'default-style';
	}

	if ( $style ) {
		$style = 'has-' . $style;
	}

	return apply_filters( 'helsinki_hero_layout_style', $style, $id );
}

function helsinki_hero_thumbnail_has_caption( int $id = 0 ) {
	if ( ! $id ) {
		$id = get_the_ID();
	}
	return helsinki_base_image_credit( get_post_thumbnail_id( $id ) ) ? true : false;
}

/**
  * Styles
  */
function helsinki_hero_styles() {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_image_styles() {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_image_mobile_styles() {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_background_image( $styles ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );

	return $styles;
}

/**
  * Classes
  */
function helsinki_hero_body_class( array $classes ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Hooks' );

	return $classes;
}

function helsinki_hero_classes( array $classes = array() ): void {
	helsinki_element_classes( 'hero', $classes );
}

function helsinki_hero_container_classes( string $default = '' ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

/**
  * Elements
  */
function helsinki_hero() {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_image( array $args = array() ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_image_element() {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_image_caption() {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_image_mobile( array $args = array() ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_image_mobile_element() {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_content( array $args = array() ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_title( array $args = array() ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_excerpt( array $args = array() ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_buttons() {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_koros( array $args = array() ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_koros_mobile( array $args = array() ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_determine_koros_name( $name, string $type, string $id ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Hooks' );

	return $name;
}

function helsinki_determine_koros_flip( bool $flipped, string $type, string $id ) {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Hooks' );

	return $flipped;
}

function helsinki_hero_overlay_diagonal() {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

function helsinki_hero_decoration_arrow() {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}

/**
  * Template actions
  */
function helsinki_hero_actions() {
	helsinki_deprecation_notice( __FUNCTION__, 'Hero_Elements' );
}
