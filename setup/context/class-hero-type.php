<?php

declare(strict_types = 1);

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Setup\Context;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

enum Hero_Type: string
{
	case BACKGROUND_IMAGE = 'background-image';
	case DIAGONAL = 'diagonal';
	case DISABLED = 'disabled';
	case IMAGE_BELOW = 'image-below';
	case IMAGE_LEFT = 'image-left';
	case IMAGE_RIGHT = 'image-right';
	case NO_IMAGE = 'no-image';
}
