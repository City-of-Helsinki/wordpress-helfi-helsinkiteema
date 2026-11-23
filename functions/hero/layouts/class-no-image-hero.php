<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

use CityOfHelsinki\WordPress\Helsinki\Theme\Setup\Context\Current_View;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Elements;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Position;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Setup;

final class No_Image_Hero implements Hero_Layout
{
	public function __construct(
		private Hero_Position $position,
		private Hero_Setup $setup
	) {}

	public function add_hooks(): void
	{
		$elements = new Hero_Elements( $this->setup );

		\add_action(
			$this->position->hook,
			array( $elements, 'element' ),
			$this->position->priority
		);

		\add_action( 'helsinki_hero', array( $elements, 'content' ), 10 );

		\add_action( 'helsinki_hero_content', array( $elements, 'title' ), 10 );
		\add_action( 'helsinki_hero_content', array( $elements, 'description' ), 20 );
		\add_action( 'helsinki_hero_content', array( $elements, 'buttons' ), 30 );

		\add_action( 'helsinki_hero_after', array( $elements, 'koros' ), 10 );
	}
}
