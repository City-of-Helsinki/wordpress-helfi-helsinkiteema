<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

final class Hero_Setup
{
	public function __construct(
		public array $classes,
		public string $title,
		public string $description = '',
		public ?Hero_Image $image = null,
		public ?Hero_Koros $koros = null,
		public array $buttons = array(),
		public bool $decoration = false,
		public bool $full_width = false,
	) {}
}
