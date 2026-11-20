<?php

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero;

if ( ! defined( 'ABSPATH' ) ) {
	die();
}

interface Hero_Layout
{
	public function add_hooks(): void;
}
