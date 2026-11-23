<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\Traits\Has_Decoration;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\Traits\Has_Image;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts\Traits\Is_Full_Width;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Elements;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Position;
use CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Hero_Setup;
use CityOfHelsinki\WordPress\Helsinki\Theme\Setup\Context\Current_View;

final class Background_Image_Hero implements Hero_Layout
{
	use Has_Decoration;
	use Has_Image;
	use Is_Full_Width;

	public function __construct(
		private Hero_Position $position,
		private Hero_Setup $setup,
		int $image_id
	) {
		$this->apply_decoration( $this->setup );
		$this->apply_image( $this->setup, $image_id );
		$this->apply_full_width( $this->setup );

		if ( $this->setup->image->exists() ) {
			$image_url = \wp_get_attachment_image_url(
				$this->setup->image->id,
				\helsinki_image_size_full()
			);

			if ( $image_url ) {
				$this->setup->image->styles = array_merge(
					$this->setup->image->styles,
					array(
						'background-image' => sprintf(
							'url(%s)',
							\esc_url( $image_url )
						),
						'background-position' => 'center',
						'background-size' => 'cover',
					)
				);
			}
		}
	}

	public function add_hooks(): void
	{
		$elements = new Hero_Elements( $this->setup );

		\add_filter( 'helsinki_hero_koros_flipped', '__return_false' );

		\add_action(
			$this->position->hook,
			array( $elements, 'element' ),
			$this->position->priority
		);

		\add_action( 'helsinki_hero', array( $elements, 'content' ), 10 );

		\add_action( 'helsinki_hero_content', array( $elements, 'title' ), 10 );
		\add_action( 'helsinki_hero_content', array( $elements, 'description' ), 20 );
		\add_action( 'helsinki_hero_content', array( $elements, 'buttons' ), 30 );

		\add_action( 'helsinki_hero_before', array( $elements, 'image' ), 20 );

		\add_action( 'helsinki_hero_image', array( $elements, 'koros' ), 10 );
		\add_action( 'helsinki_hero_image', array( $elements, 'caption' ), 11 );

		\add_action( 'helsinki_hero_after', array( $elements, 'mobile_koros' ), 10 );
		\add_action( 'helsinki_hero_after', array( $elements, 'mobile_image' ), 20 );
		\add_action( 'helsinki_hero_after', array( $elements, 'decoration' ), 30 );

		\add_action( 'helsinki_hero_mobile_image', array( $elements, 'image_element' ), 10 );
		\add_action( 'helsinki_hero_mobile_image', array( $elements, 'caption' ), 11 );
	}
}
