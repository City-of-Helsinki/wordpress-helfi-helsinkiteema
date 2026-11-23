<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero\Layouts;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

interface Hero_Layout
{
	public function add_hooks(): void;
}
