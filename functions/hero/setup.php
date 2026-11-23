<?php

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Hooks;
use CityOfHelsinki\WordPress\Helsinki\Theme\Setup\Context\Current_View;
use CityOfHelsinki\WordPress\Helsinki\Theme\Setup\Context\Hero_Type;

add_action( 'helsinki_setup_current_view', 'helsinki_setup_hero' );
function helsinki_setup_hero( Current_View $view ): void {
	$hooks = new Hero_Hooks( $view );

	\add_action( 'helsinki_front_page_template', array( $hooks, 'front_page_hero' ) );
	\add_action( 'helsinki_single_page_template', array( $hooks, 'page_hero' ) );
	\add_action( 'helsinki_archive_page_template', array( $hooks, 'archive_hero' ) );
}
