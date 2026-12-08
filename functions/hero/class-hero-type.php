<?php

declare(strict_types = 1);

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Functions\Hero;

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

	public function label(): string
	{
		return match($this) {
			self::BACKGROUND_IMAGE => __( 'Background image', 'helsinki-universal' ),
			self::DIAGONAL => __( 'Diagonal', 'helsinki-universal' ),
			self::DISABLED => __( 'Disabled', 'helsinki-universal' ),
			self::IMAGE_BELOW => __( 'Image below', 'helsinki-universal' ),
			self::IMAGE_LEFT => __( 'Image on left', 'helsinki-universal' ),
			self::IMAGE_RIGHT => __( 'Image on right', 'helsinki-universal' ),
			self::NO_IMAGE => __( 'No image', 'helsinki-universal' ),
		};
	}

	public static function style_options(): array
	{
		return array_reduce(
			self::cases(),
			function($options, $type) {
				if (self::DISABLED !== $type) {
					$options[$type->value] = $type->label();
				}

				return $options;
			},
			array()
		);
	}
}
