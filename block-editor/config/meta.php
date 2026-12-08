<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Type;

function helsinki_block_editor_hero_style_options(): array {
	return Hero_Type::style_options();
}

function helsinki_block_editor_meta_config(): array {
	return apply_filters(
		'helsinki_block_editor_meta_config',
		array(
			array(
				'type' => 'page',
				'key' => 'disable_page_hero',
				'args' => array(
					'show_in_rest' => true,
					'single' => true,
					'type' => 'boolean',
					'sanitize_callback' => 'helsinki_block_editor_meta_sanitize_bool',
				),
			),
			array(
				'type' => 'page',
				'key' => 'hero_cta_url',
				'args' => array(
					'show_in_rest' => true,
					'single' => true,
					'type' => 'string',
					'sanitize_callback' => 'helsinki_block_editor_meta_sanitize_url',
				),
			),
			array(
				'type' => 'page',
				'key' => 'hero_cta_text',
				'args' => array(
					'show_in_rest' => true,
					'single' => true,
					'type' => 'string',
					'sanitize_callback' => 'helsinki_block_editor_meta_sanitize_string',
				),
			),
			array(
				'type' => 'page',
				'key' => 'hero_cta_2_url',
				'args' => array(
					'show_in_rest' => true,
					'single' => true,
					'type' => 'string',
					'sanitize_callback' => 'helsinki_block_editor_meta_sanitize_url',
				),
			),
			array(
				'type' => 'page',
				'key' => 'hero_cta_2_text',
				'args' => array(
					'show_in_rest' => true,
					'single' => true,
					'type' => 'string',
					'sanitize_callback' => 'helsinki_block_editor_meta_sanitize_string',
				),
			),
			array(
				'type' => 'page',
				'key' => 'hero_layout_style',
				'args' => array(
					'show_in_rest' => true,
					'single' => true,
					'type' => 'string',
					'default' => Hero_Type::NO_IMAGE->value,
					'sanitize_callback' => 'helsinki_block_editor_meta_sanitize_string',
				),
			),
			array(
				'type' => 'page',
				'key' => 'hide_featured_image',
				'args' => array(
					'show_in_rest' => true,
					'single' => true,
					'type' => 'boolean',
					'sanitize_callback' => 'helsinki_block_editor_meta_sanitize_bool',
				),
			),
			array(
				'type' => 'page',
				'key' => 'table_of_contents_enabled',
				'args' => array(
					'show_in_rest' => true,
					'single' => true,
					'type' => 'boolean',
					'sanitize_callback' => 'helsinki_block_editor_meta_sanitize_bool',
				),
			),
			array(
				'type' => 'page',
				'key' => 'sidebar_heading',
				'args' => array(
					'show_in_rest' => true,
					'single' => true,
					'type' => 'string',
					'sanitize_callback' => 'helsinki_block_editor_meta_sanitize_string',
				),
			),
			array(
				'type' => 'page',
				'key' => 'sidebar_content',
				'args' => array(
					'show_in_rest' => true,
					'single' => true,
					'type' => 'string',
					'sanitize_callback' => 'helsinki_block_editor_meta_sanitize_wp_editor',
				),
			),
		)
	);
}
