<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

final class Hero_Koros
{
	public function __construct(
		public string $type,
		public ?string $name = null,
		public bool $flipped = false
	) {}
}
