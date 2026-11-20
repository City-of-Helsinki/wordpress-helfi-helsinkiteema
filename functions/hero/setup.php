<?php

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Background_Image_Hero;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Diagonal_Hero;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Disabled_Hero;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Image_Below_Hero;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Image_Left_Hero;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Image_Right_Hero;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\No_Image_Hero;
use CityOfHelsinki\WordPress\Helsinki\Theme\Setup\Context\Current_View;
use CityOfHelsinki\WordPress\Helsinki\Theme\Setup\Context\Hero_Type;

add_action( 'helsinki_setup_current_view', 'helsinki_setup_hero' );
function helsinki_setup_hero( Current_View $view ): void {
	$layout = match( $view->hero_type() ) {
		Hero_Type::BACKGROUND_IMAGE => new Background_Image_Hero( $view ),
		Hero_Type::DIAGONAL => new Diagonal_Hero( $view ),
		Hero_Type::DISABLED => new Disabled_Hero( $view ),
		Hero_Type::IMAGE_BELOW => new Image_Below_Hero( $view ),
		Hero_Type::IMAGE_LEFT => new Image_Left_Hero( $view ),
		Hero_Type::IMAGE_RIGHT => new Image_Right_Hero( $view ),
		Hero_Type::NO_IMAGE => new No_Image_Hero( $view ),
	};

	$layout->add_hooks();
}
