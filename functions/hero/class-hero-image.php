<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

final class Hero_Image
{
	public function __construct(
		public int $id,
		public string $caption = '',
		public string $size = 'large',
		public array $styles = array(),
	) {}

	public function exists(): bool
	{
		return $this->id
			&& ! empty( \wp_get_attachment_image_src( $this->id ) );
	}
}
