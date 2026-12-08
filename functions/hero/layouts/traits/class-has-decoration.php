<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\Traits;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Setup;

trait Has_Decoration
{
	private function apply_decoration( Hero_Setup $setup ): void
	{
		$setup->decoration = true;
		$setup->classes[] = 'has-decoration-arrow';
	}
}
