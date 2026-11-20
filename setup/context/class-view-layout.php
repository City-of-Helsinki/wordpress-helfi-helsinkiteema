<?php

declare(strict_types = 1);

namespace CityOfHelsinki\WordPress\Helsinki\Theme\Setup\Context;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

enum View_Layout: string
{
	case DEFAULT = 'default';
	case WITH_SIDEBAR = 'with-sidebar';
	case NO_SIDEBAR = 'no-sidebar';
	case LANDING_PAGE = 'landing-page';

	public function restricted_width(): bool
	{
		return $this === View_Layout::DEFAULT
			|| $this === View_Layout::WITH_SIDEBAR;
	}

	public function has_sidebar(): bool
	{
		return $this === View_Layout::WITH_SIDEBAR;
	}
}
