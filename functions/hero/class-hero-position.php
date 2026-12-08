<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

final class Hero_Position
{
	public function __construct(
		public string $hook,
		public int $priority = 10
	) {}
}
