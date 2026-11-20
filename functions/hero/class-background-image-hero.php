<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

use CityOfHelsinki\WordPress\Helsinki\Theme\Setup\Context\Current_View;

final class Background_Image_Hero implements Hero_Layout
{
	public function __construct(
		private Current_View $view
	) {}

	public function add_hooks(): void
	{
		//
	}
}
