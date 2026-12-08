<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\Traits;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Setup;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Image;

trait Has_Image
{
	private function apply_image( Hero_Setup $setup, int $id ): void
	{
		$setup->image = new Hero_Image( $id, \helsinki_base_image_credit( $id ) );

		if ( $setup->image->exists() ) {
			$setup->classes[] = 'has-thumbnail';

			if ( $setup->image->caption ) {
				$setup->classes[] = 'has-thumbnail-caption';
			}
		}
	}
}
