<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\Traits;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Setup;

trait Is_Full_Width
{
	private function apply_full_width( Hero_Setup $setup ): void
	{
		$setup->full_width = true;
		$setup->classes[] = 'is-full-width';

		if ( $setup->image ) {
			$setup->image->size = \helsinki_image_size_full();
		}
	}
}
