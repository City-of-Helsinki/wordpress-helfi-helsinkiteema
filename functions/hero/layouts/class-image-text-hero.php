<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\Traits\Has_Decoration;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\Traits\Has_Image;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Elements;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Position;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Setup;
use CityOfHelsinki\WordPress\Helsinki\Theme\Setup\Context\Current_View;

final class Image_Text_Hero implements Hero_Layout
{
	use Has_Decoration;
	use Has_Image;

	public function __construct(
		private Hero_Position $position,
		private Hero_Setup $setup,
		int $image_id
	) {
		$this->apply_decoration( $this->setup );
		$this->apply_image( $this->setup, $image_id );
	}

	public function add_hooks(): void
	{
		$elements = new Hero_Elements( $this->setup );

		\add_action(
			$this->position->hook,
			array( $elements, 'element' ),
			$this->position->priority
		);

		\add_action( 'helsinki_hero', array( $elements, 'content' ), 10 );
		\add_action( 'helsinki_hero', array( $elements, 'image' ), 20 );
		\add_action( 'helsinki_hero_image', array( $elements, 'image_element' ), 10 );

		\add_action( 'helsinki_hero_content', array( $elements, 'title' ), 10 );
		\add_action( 'helsinki_hero_content', array( $elements, 'description' ), 20 );
		\add_action( 'helsinki_hero_content', array( $elements, 'buttons' ), 30 );

		\add_action( 'helsinki_hero_after', array( $elements, 'koros' ), 10 );

		\add_action( 'helsinki_hero_after', array( $elements, 'mobile_image' ), 20 );
		\add_action( 'helsinki_hero_mobile_image', array( $elements, 'image_element' ), 10 );
		\add_action( 'helsinki_hero_mobile_image', array( $elements, 'caption' ), 11 );

		\add_action( 'helsinki_hero_after', array( $elements, 'decoration' ), 30 );
	}
}
