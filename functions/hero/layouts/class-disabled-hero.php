<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

final class Disabled_Hero implements Hero_Layout
{
	public function add_hooks(): void
	{}
}
